<?php

namespace Tests\Feature;

use App\Logging\SanitizarExcecoes;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\PersonalAccessToken;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\TestHandler;
use Monolog\Level;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class AuthAuditSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA = 'Senha ficticia de auditoria 2026!';

    private const UUID_V4 = '/\A[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'sanctum.expiration' => 120,
            'sanctum.stateful' => ['127.0.0.1:5500'],
            'logging.default' => 'null',
            'app.debug' => false,
        ]);
    }

    // Substitui somente a saida do canal de auditoria por memoria.
    // Antes da implementacao, permite testar sem acionar o fallback.
    private function configurarHandler(): TestHandler
    {
        config([
            'logging.channels.auditoria' => array_replace(
                config('logging.channels.auditoria', []),
                [
                    'driver' => 'monolog',
                    'handler' => TestHandler::class,
                    'level' => 'info',
                ]
            ),
        ]);

        Log::forgetChannel('auditoria');

        $handler = new TestHandler();
        Log::channel('auditoria')->getLogger()->setHandlers([$handler]);

        return $handler;
    }

    public static function tiposAutenticacao(): array
    {
        return [
            'bearer' => ['bearer'],
            'sessao' => ['session'],
        ];
    }

    public static function credenciaisInvalidas(): array
    {
        return [
            'conta existente' => [true],
            'conta inexistente' => [false],
        ];
    }

    private function prepararAutenticacao(string $tipo): void
    {
        if ($tipo === 'session') {
            $this->withHeaders([
                'Origin' => 'http://127.0.0.1:5500',
                'Referer' => 'http://127.0.0.1:5500/frontend/',
            ]);
        }
    }

    private function criarUsuario(): User
    {
        return User::factory()->create([
            'name' => 'Nome ficticio auditoria',
            'email' => 'auditoria@example.test',
            'password' => Hash::make(self::SENHA),
        ]);
    }

    private function verificarEvento(
        TestHandler $handler,
        TestResponse $resposta,
        string $evento,
        string $resultado,
        ?int $usuarioId,
        string $tipo,
        array $segredos = []
    ): void {
        $registros = $handler->getRecords();
        $this->assertCount(1, $registros);
        $registro = $registros[0];

        $id = (string) $resposta->headers->get('X-Request-ID');
        $this->assertMatchesRegularExpression(self::UUID_V4, $id);
        $this->assertSame($evento, $registro->message);
        $this->assertSame(
            $resultado === 'sucesso' ? Level::Info : Level::Warning,
            $registro->level
        );

        // Lista de campos permitidos: nao aceita payloads completos.
        $this->assertEquals([
            'resultado' => $resultado,
            'usuario_id' => $usuarioId,
            'tipo_autenticacao' => $tipo,
            'request_id' => $id,
        ], $registro->context);
        $this->assertSame([], $registro->extra);

        $conteudo = (new LineFormatter())->format($registro);
        foreach ($segredos as $segredo) {
            $this->assertNotSame('', $segredo);
            $this->assertStringNotContainsString($segredo, $conteudo);
        }
    }

    public function test_canal_dedicado_possui_configuracao_segura(): void
    {
        $canal = config('logging.channels.auditoria');

        $this->assertIsArray($canal);
        $this->assertSame('daily', $canal['driver']);
        $this->assertSame('info', $canal['level']);
        $this->assertSame(storage_path('logs/auditoria.log'), $canal['path']);
        $this->assertSame(14, (int) $canal['max_files']);
        $this->assertContains(SanitizarExcecoes::class, $canal['tap']);
    }

    #[DataProvider('tiposAutenticacao')]
    public function test_login_bem_sucedido_registra_evento(string $tipo): void
    {
        $handler = $this->configurarHandler();
        $this->prepararAutenticacao($tipo);
        $user = $this->criarUsuario();

        $resposta = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ])->assertOk()->assertJsonPath('tipo_autenticacao', $tipo);

        $segredos = [self::SENHA, $user->email, $user->name, $user->password];

        if ($tipo === 'bearer') {
            $this->assertDatabaseCount('personal_access_tokens', 1);
            $segredos[] = (string) $resposta->json('token');
        } else {
            $this->assertAuthenticatedAs($user, 'web');
            $this->assertDatabaseCount('personal_access_tokens', 0);
        }

        $this->verificarEvento($handler, $resposta, 'auth.login', 'sucesso',
            (int) $user->id, $tipo, $segredos);
    }

    #[DataProvider('credenciaisInvalidas')]
    public function test_login_invalido_nao_identifica_conta(bool $existe): void
    {
        $handler = $this->configurarHandler();
        $email = 'auditoria@example.test';
        if ($existe) {
            $this->criarUsuario();
        }

        $senha = 'Senha incorreta ficticia!';
        $resposta = $this->postJson('/api/login', [
            'email' => $email,
            'password' => $senha,
        ])->assertUnprocessable()->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->verificarEvento($handler, $resposta, 'auth.login',
            'credenciais_invalidas', null, 'bearer', [$email, $senha]);
    }

    #[DataProvider('tiposAutenticacao')]
    public function test_cadastro_bem_sucedido_registra_evento(string $tipo): void
    {
        $handler = $this->configurarHandler();
        $this->prepararAutenticacao($tipo);
        $email = 'cadastro-auditoria@example.test';
        $nome = 'Cadastro ficticio auditoria';

        $resposta = $this->postJson('/api/register', [
            'name' => $nome,
            'email' => $email,
            'password' => self::SENHA,
        ])->assertCreated()->assertJsonPath('tipo_autenticacao', $tipo);

        $user = User::where('email', $email)->sole();
        $segredos = [$nome, $email, self::SENHA, $user->password];

        if ($tipo === 'bearer') {
            $this->assertDatabaseCount('personal_access_tokens', 1);
            $segredos[] = (string) $resposta->json('token');
        } else {
            $this->assertAuthenticatedAs($user, 'web');
            $this->assertDatabaseCount('personal_access_tokens', 0);
        }

        $this->verificarEvento($handler, $resposta, 'auth.register', 'sucesso',
            (int) $user->id, $tipo, $segredos);
    }

    #[DataProvider('tiposAutenticacao')]
    public function test_logout_registra_usuario_original(string $tipo): void
    {
        $handler = $this->configurarHandler();
        $this->prepararAutenticacao($tipo);
        $user = $this->criarUsuario();
        $segredos = [$user->email, $user->name, $user->password];

        if ($tipo === 'bearer') {
            $token = $user->createToken('teste', ['*'], now()->addHour())->plainTextToken;
            $segredos[] = $token;
            $this->withToken($token);
        } else {
            $this->withSession([Auth::guard('web')->getName() => $user->id]);
        }

        $resposta = $this->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        if ($tipo === 'session') {
            $this->assertGuest('web');
        }

        $this->verificarEvento($handler, $resposta, 'auth.logout', 'sucesso',
            (int) $user->id, $tipo, $segredos);
    }

    public function test_rollback_cadastro_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();
        // Simula falha depois de inserir o token, ainda dentro da transacao.
        PersonalAccessToken::created(static function (): void {
            throw new RuntimeException('Falha ficticia de emissao.');
        });

        $this->postJson('/api/register', [
            'name' => 'Cadastro rollback',
            'email' => 'rollback@example.test',
            'password' => self::SENHA,
        ])->assertStatus(500);

        $this->assertDatabaseMissing('users', ['email' => 'rollback@example.test']);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertCount(0, $handler->getRecords());
    }

    public function test_rollback_login_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();
        $user = $this->criarUsuario();
        PersonalAccessToken::created(static function (): void {
            throw new RuntimeException('Falha ficticia de emissao.');
        });

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ])->assertStatus(500);

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertCount(0, $handler->getRecords());
    }
}