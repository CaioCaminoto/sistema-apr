<?php

namespace Tests\Feature;

use App\Models\CatalogoRisco;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\TestHandler;
use Monolog\Level;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class CatalogoAuditSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const UUID_V4 = '/\A[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'logging.default' => 'null',
            'app.debug' => false,
        ]);
    }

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

    private function autenticar(bool $admin = true): User
    {
        $user = User::factory()->create();
        $user->role = $admin ? User::ROLE_ADMIN : User::ROLE_ALUNO;
        $user->save();
        Sanctum::actingAs($user);

        return $user;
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

    private function criarItem(): CatalogoRisco
    {
        return CatalogoRisco::create($this->dadosCatalogo());
    }

    private function capturarEstado(): array
    {
        return DB::table('catalogo_riscos')->orderBy('id')->get()
            ->map(fn ($registro) => (array) $registro)->all();
    }

    private function executarOperacao(string $operacao, ?int $id): TestResponse
    {
        return match ($operacao) {
            'store' => $this->postJson('/api/catalogo-riscos', $this->dadosCatalogo()),
            'update' => $this->patchJson('/api/catalogo-riscos/'.$id, [
                'categoria' => 'ALTERACAO_FICTICIA_AUDIT',
            ]),
            'destroy' => $this->deleteJson('/api/catalogo-riscos/'.$id),
        };
    }

    private function verificarEvento(
        TestHandler $handler,
        TestResponse $resposta,
        string $evento,
        User $admin,
        int $itemId
    ): void {
        $registros = $handler->getRecords();
        $this->assertCount(1, $registros);
        $registro = $registros[0];
        $requestId = (string) $resposta->headers->get('X-Request-ID');

        $this->assertMatchesRegularExpression(self::UUID_V4, $requestId);
        $this->assertSame($evento, $registro->message);
        $this->assertSame(Level::Info, $registro->level);
        $this->assertEquals([
            'resultado' => 'sucesso',
            'usuario_id' => (int) $admin->id,
            'recurso_id' => $itemId,
            'request_id' => $requestId,
        ], $registro->context);
        $this->assertSame([], $registro->extra);

        $conteudo = (new LineFormatter())->format($registro);
        foreach ([
            ...array_values($this->dadosCatalogo()),
            'ALTERACAO_FICTICIA_AUDIT',
            $admin->email,
        ] as $dado) {
            $this->assertStringNotContainsString($dado, $conteudo);
        }
    }

    public function test_criacao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        $admin = $this->autenticar();

        $resposta = $this->executarOperacao('store', null)->assertCreated();
        $id = (int) $resposta->json('id');

        $this->assertDatabaseHas('catalogo_riscos', ['id' => $id] + $this->dadosCatalogo());
        $this->verificarEvento($handler, $resposta, 'catalogo.store', $admin, $id);
    }

    public function test_atualizacao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        $admin = $this->autenticar();
        $item = $this->criarItem();

        $resposta = $this->executarOperacao('update', (int) $item->id)->assertOk();
        $this->assertDatabaseHas('catalogo_riscos', [
            'id' => $item->id,
            'categoria' => 'ALTERACAO_FICTICIA_AUDIT',
        ]);
        $this->verificarEvento($handler, $resposta, 'catalogo.update', $admin, (int) $item->id);
    }

    public function test_exclusao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        $admin = $this->autenticar();
        $item = $this->criarItem();

        $resposta = $this->executarOperacao('destroy', (int) $item->id)->assertOk();
        $this->assertDatabaseMissing('catalogo_riscos', ['id' => $item->id]);
        $this->verificarEvento($handler, $resposta, 'catalogo.destroy', $admin, (int) $item->id);
    }

    public static function operacoes(): array
    {
        return [
            'criacao' => ['store', 'creating'],
            'atualizacao' => ['update', 'updating'],
            'exclusao' => ['destroy', 'deleting'],
        ];
    }

    #[DataProvider('operacoes')]
    public function test_falha_antes_da_escrita_nao_registra_sucesso(string $operacao, string $evento): void
    {
        $handler = $this->configurarHandler();
        $this->autenticar();
        $id = $operacao === 'store' ? null : (int) $this->criarItem()->id;
        $estado = $this->capturarEstado();
        $dispatcher = CatalogoRisco::getEventDispatcher();
        $this->assertNotNull($dispatcher);
        CatalogoRisco::setEventDispatcher(clone $dispatcher);
        $executado = false;

        try {
            CatalogoRisco::$evento(function () use (&$executado): void {
                $executado = true;
                throw new RuntimeException('FALHA_FICTICIA_AUDIT_CATALOGO');
            });
            $resposta = $this->executarOperacao($operacao, $id);
        } finally {
            CatalogoRisco::setEventDispatcher($dispatcher);
        }

        $resposta->assertStatus(500);
        $this->assertTrue($executado);
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    #[DataProvider('operacoes')]
    public function test_cancelamento_pelo_model_nao_indica_sucesso(string $operacao, string $evento): void
    {
        $handler = $this->configurarHandler();
        $this->autenticar();
        $id = $operacao === 'store' ? null : (int) $this->criarItem()->id;
        $estado = $this->capturarEstado();
        $dispatcher = CatalogoRisco::getEventDispatcher();
        $this->assertNotNull($dispatcher);
        CatalogoRisco::setEventDispatcher(clone $dispatcher);
        $executado = false;

        try {
            // Simula cancelamento explicito da operacao pelo Eloquent.
            CatalogoRisco::$evento(function () use (&$executado): bool {
                $executado = true;
                return false;
            });
            $resposta = $this->executarOperacao($operacao, $id);
        } finally {
            CatalogoRisco::setEventDispatcher($dispatcher);
        }

        $this->assertTrue($executado);
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
        $resposta->assertStatus(500);
    }

    #[DataProvider('operacoes')]
    public function test_aluno_nao_registra_sucesso(string $operacao, string $evento): void
    {
        $handler = $this->configurarHandler();
        $this->autenticar(false);
        $id = $operacao === 'store' ? null : (int) $this->criarItem()->id;
        $estado = $this->capturarEstado();

        $this->executarOperacao($operacao, $id)->assertForbidden();
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    #[DataProvider('operacoes')]
    public function test_nao_autenticado_nao_registra_sucesso(string $operacao, string $evento): void
    {
        $handler = $this->configurarHandler();
        $id = $operacao === 'store' ? null : (int) $this->criarItem()->id;
        $estado = $this->capturarEstado();

        $this->executarOperacao($operacao, $id)->assertUnauthorized();
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public function test_cadastro_invalido_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();
        $this->autenticar();
        $estado = $this->capturarEstado();

        $this->postJson('/api/catalogo-riscos', [])->assertUnprocessable();
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public function test_atualizacao_invalida_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();
        $this->autenticar();
        $item = $this->criarItem();
        $estado = $this->capturarEstado();

        $this->patchJson('/api/catalogo-riscos/'.$item->id, [
            'categoria' => str_repeat('a', 256),
        ])->assertUnprocessable();
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public static function operacoesComId(): array
    {
        return ['atualizacao' => ['update'], 'exclusao' => ['destroy']];
    }

    #[DataProvider('operacoesComId')]
    public function test_item_inexistente_nao_registra_sucesso(string $operacao): void
    {
        $handler = $this->configurarHandler();
        $this->autenticar();
        $estado = $this->capturarEstado();
        $id = (int) CatalogoRisco::query()->max('id') + 1;

        $this->executarOperacao($operacao, $id)->assertNotFound();
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public function test_consultas_nao_geram_eventos_de_alteracao(): void
    {
        $handler = $this->configurarHandler();
        $this->autenticar(false);
        $item = $this->criarItem();

        $this->getJson('/api/catalogo-riscos')->assertOk();
        $this->getJson('/api/catalogo-riscos/'.$item->id)->assertOk();
        $this->assertSame([], $handler->getRecords());
    }
}