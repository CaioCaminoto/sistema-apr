<?php

namespace Tests\Feature;

use App\Models\CatalogoRisco;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use Monolog\Handler\TestHandler;
use Monolog\LogRecord;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class AuditFailureSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA = 'Senha ficticia de auditoria 2026!';

    private const SEGREDO_FICTICIO = 'FALHA_FICTICIA_COM_DADO_PRIVADO_AUDIT';

    private const FALLBACK = 'APR: falha no registro de auditoria.';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'sanctum.expiration' => 120,
            'sanctum.stateful' => ['127.0.0.1:5500'],
            'logging.default' => 'null',
            'app.debug' => false,
            'logging.channels.auditoria' => array_replace(
                config('logging.channels.auditoria', []),
                ['driver' => 'monolog', 'handler' => TestHandler::class, 'level' => 'info']
            ),
        ]);
        Log::forgetChannel('auditoria');
        // Fixtures da API podem registrar em memoria, sem acessar os logs reais.
        Log::channel('auditoria')->getLogger()->setHandlers([new TestHandler]);
    }

    private function executarComFalha(string $evento, callable $operacao): TestResponse
    {
        $logger = Log::channel('auditoria')->getLogger();
        $anteriores = $logger->getHandlers();
        $handler = new class(self::SEGREDO_FICTICIO) extends TestHandler
        {
            public function __construct(private readonly string $segredo)
            {
                parent::__construct();
            }

            protected function write(LogRecord $record): void
            {
                // Registra a tentativa em memoria, depois simula falha de escrita.
                parent::write($record);
                throw new RuntimeException($this->segredo);
            }
        };

        $arquivo = tempnam(sys_get_temp_dir(), 'apr-audit-');
        $this->assertNotFalse($arquivo);
        $anterior = ini_get('error_log');
        try {
            $this->assertNotFalse(ini_set('error_log', $arquivo));
            $logger->setHandlers([$handler]);
            $resposta = $operacao();
            $fallback = file_get_contents($arquivo);
            $this->assertNotFalse($fallback);
        } finally {
            $logger->setHandlers($anteriores);
            if ($anterior !== false) {
                ini_set('error_log', $anterior);
            }
            unlink($arquivo);
        }

        $registros = $handler->getRecords();
        $this->assertCount(1, $registros, sprintf(
            'Evento %s: HTTP %d; tentativas no handler: %d; mensagens de contingencia: %d.',
            $evento,
            $resposta->getStatusCode(),
            count($registros),
            substr_count($fallback, self::FALLBACK)
        ));
        $this->assertSame($evento, $registros[0]->message);
        $this->assertSame(1, substr_count($fallback, self::FALLBACK));
        $this->assertStringNotContainsString(self::SEGREDO_FICTICIO, $fallback);
        $this->assertStringNotContainsString(self::SEGREDO_FICTICIO, (string) $resposta->getContent());
        $this->assertStringNotContainsString(self::FALLBACK, (string) $resposta->getContent());
        $this->assertSame(
            $resposta->headers->get('X-Request-ID'),
            $registros[0]->context['request_id'] ?? null
        );
        $this->assertNotEmpty($resposta->headers->get('X-Request-ID'));

        return $resposta;
    }

    public static function tiposAutenticacao(): array
    {
        return ['bearer' => ['bearer'], 'sessao' => ['session']];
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
            'email' => 'falha-audit@example.test',
            'password' => Hash::make(self::SENHA),
        ]);
    }

    #[DataProvider('tiposAutenticacao')]
    public function test_cadastro_permanece_bem_sucedido(string $tipo): void
    {
        $this->prepararAutenticacao($tipo);
        $resposta = $this->executarComFalha('auth.register', fn () => $this->postJson('/api/register', [
            'name' => 'Cadastro ficticio auditoria',
            'email' => 'cadastro-falha@example.test',
            'password' => self::SENHA,
        ]))->assertCreated()->assertJsonPath('tipo_autenticacao', $tipo);

        $user = User::where('email', 'cadastro-falha@example.test')->sole();
        $this->verificarAutenticacao($tipo, $user, $resposta);
    }

    #[DataProvider('tiposAutenticacao')]
    public function test_login_permanece_bem_sucedido(string $tipo): void
    {
        $this->prepararAutenticacao($tipo);
        $user = $this->criarUsuario();
        $resposta = $this->executarComFalha('auth.login', fn () => $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ]))->assertOk()->assertJsonPath('tipo_autenticacao', $tipo);

        $this->verificarAutenticacao($tipo, $user, $resposta);
    }

    private function verificarAutenticacao(string $tipo, User $user, TestResponse $resposta): void
    {
        if ($tipo === 'bearer') {
            $this->assertDatabaseCount('personal_access_tokens', 1);
            $this->assertNotEmpty($resposta->json('token'));
            $this->assertSame(1, $user->tokens()->count());
        } else {
            $this->assertAuthenticatedAs($user, 'web');
            $this->assertDatabaseCount('personal_access_tokens', 0);
        }
    }

    #[DataProvider('tiposAutenticacao')]
    public function test_logout_permanece_bem_sucedido(string $tipo): void
    {
        $this->prepararAutenticacao($tipo);
        $user = $this->criarUsuario();
        if ($tipo === 'bearer') {
            $this->withToken($user->createToken('teste', ['*'], now()->addHour())->plainTextToken);
        } else {
            $this->withSession([Auth::guard('web')->getName() => $user->id]);
        }

        $this->executarComFalha('auth.logout', fn () => $this->postJson('/api/logout'))->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        if ($tipo === 'session') {
            $this->assertGuest('web');
        }
    }

    public static function contas(): array
    {
        return ['existente' => [true], 'inexistente' => [false]];
    }

    #[DataProvider('contas')]
    public function test_login_invalido_continua_rejeitado(bool $existe): void
    {
        if ($existe) {
            $this->criarUsuario();
        }
        $this->executarComFalha('auth.login', fn () => $this->postJson('/api/login', [
            'email' => 'falha-audit@example.test',
            'password' => 'Senha incorreta ficticia!',
        ]))->assertUnprocessable()->assertJsonValidationErrors(['email']);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertGuest('web');
    }

    public static function operacoes(): array
    {
        return ['criacao' => ['store'], 'atualizacao' => ['update'], 'exclusao' => ['destroy']];
    }

    private function dadosCliente(): array
    {
        return [
            'nome' => 'CLIENTE_FICTICIO_AUDIT',
            'endereco' => 'ENDERECO_FICTICIO_AUDIT',
            'numero' => '98765',
            'complemento' => 'COMPLEMENTO_FICTICIO_AUDIT',
            'bairro' => 'BAIRRO_FICTICIO_AUDIT',
            'cidade' => 'CIDADE_FICTICIA_AUDIT',
            'estado' => 'SP',
            'tel_residencial' => '1900000000',
            'tel_celular' => '19000000000',
            'email' => 'cliente.audit@example.com',
        ];
    }

    private function dadosApr(int $clienteId): array
    {
        return [
            'cliente_id' => $clienteId,
            'local' => 'LOCAL_FICTICIO_AUDIT_APR',
            'atividade' => 'ATIVIDADE_FICTICIA_AUDIT_APR',
            'responsavel_nome' => 'RESPONSAVEL_FICTICIO_AUDIT_APR',
            'responsavel_crea' => null,
            'data_emissao' => '2026-11-30',
            'etapas' => [[
                'numero_etapa' => 1,
                'descricao' => 'ETAPA_FICTICIA_AUDIT_APR',
                'riscos_envolvidos' => 'RISCO_FICTICIO_AUDIT_APR',
                'medidas_controle' => 'MEDIDA_FICTICIA_AUDIT_APR',
            ]],
            'executantes' => [[
                'nome' => 'EXECUTANTE_FICTICIO_AUDIT_APR',
                'funcao' => 'Aluno',
                'matricula' => null,
            ]],
        ];
    }

    private function dadosCatalogo(): array
    {
        return [
            'categoria' => 'CATEGORIA_FICTICIA_AUDIT',
            'descricao_etapa' => 'DESCRICAO_FICTICIA_AUDIT',
            'riscos_envolvidos' => 'RISCO_FICTICIO_AUDIT',
            'epis_medidas_controle' => 'CONTROLE_FICTICIO_AUDIT',
        ];
    }

    #[DataProvider('operacoes')]
    public function test_cliente_preserva_resultado(string $operacao): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $id = $operacao === 'store' ? null : $user->clientes()->create($this->dadosCliente())->id;
        $resposta = $this->executarComFalha('cliente.'.$operacao, fn () => match ($operacao) {
            'store' => $this->postJson('/api/clientes', $this->dadosCliente()),
            'update' => $this->patchJson('/api/clientes/'.$id, ['nome' => 'Cliente alterado']),
            'destroy' => $this->deleteJson('/api/clientes/'.$id),
        });
        if ($operacao === 'store') {
            $resposta->assertCreated();
            $this->assertDatabaseHas('clientes', ['id' => $resposta->json('id'), 'user_id' => $user->id] + $this->dadosCliente());
        } elseif ($operacao === 'update') {
            $resposta->assertOk();
            $this->assertDatabaseHas('clientes', ['id' => $id, 'nome' => 'Cliente alterado']);
        } else {
            $resposta->assertOk();
            $this->assertDatabaseMissing('clientes', ['id' => $id]);
        }
    }

    #[DataProvider('operacoes')]
    public function test_apr_preserva_resultado(string $operacao): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $cliente = $user->clientes()->create($this->dadosCliente());
        $dados = $this->dadosApr((int) $cliente->id);
        $id = $operacao === 'store' ? null : $this->postJson('/api/aprs', $dados)->assertCreated()->json('id');
        $resposta = $this->executarComFalha('apr.'.$operacao, fn () => match ($operacao) {
            'store' => $this->postJson('/api/aprs', $dados),
            'update' => $this->patchJson('/api/aprs/'.$id, ['versao' => 1, 'local' => 'Local alterado']),
            'destroy' => $this->deleteJson('/api/aprs/'.$id),
        });
        if ($operacao === 'store') {
            $resposta->assertCreated();
            $this->assertDatabaseHas('aprs', ['id' => $resposta->json('id'), 'user_id' => $user->id, 'cliente_id' => $cliente->id]);
        } elseif ($operacao === 'update') {
            $resposta->assertOk()->assertJsonPath('versao', 2);
            $this->assertDatabaseHas('aprs', ['id' => $id, 'versao' => 2, 'local' => 'Local alterado']);
        } else {
            $resposta->assertOk();
            $this->assertDatabaseMissing('aprs', ['id' => $id]);
        }
    }

    #[DataProvider('operacoes')]
    public function test_catalogo_preserva_resultado(string $operacao): void
    {
        $user = User::factory()->create();
        $user->role = User::ROLE_ADMIN;
        $user->save();
        Sanctum::actingAs($user);
        $id = $operacao === 'store' ? null : CatalogoRisco::create($this->dadosCatalogo())->id;
        $resposta = $this->executarComFalha('catalogo.'.$operacao, fn () => match ($operacao) {
            'store' => $this->postJson('/api/catalogo-riscos', $this->dadosCatalogo()),
            'update' => $this->patchJson('/api/catalogo-riscos/'.$id, ['categoria' => 'Categoria alterada']),
            'destroy' => $this->deleteJson('/api/catalogo-riscos/'.$id),
        });
        if ($operacao === 'store') {
            $resposta->assertCreated();
            $this->assertDatabaseHas('catalogo_riscos', ['id' => $resposta->json('id')] + $this->dadosCatalogo());
        } elseif ($operacao === 'update') {
            $resposta->assertOk();
            $this->assertDatabaseHas('catalogo_riscos', ['id' => $id, 'categoria' => 'Categoria alterada']);
        } else {
            $resposta->assertOk();
            $this->assertDatabaseMissing('catalogo_riscos', ['id' => $id]);
        }
    }
}
