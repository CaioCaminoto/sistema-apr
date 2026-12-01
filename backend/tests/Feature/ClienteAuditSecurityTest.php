<?php

namespace Tests\Feature;

use App\Models\Cliente;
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

class ClienteAuditSecurityTest extends TestCase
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
        // Mantem a sanitizacao do canal e substitui a saida por memoria.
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

    private function autenticar(): User
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        return $user;
    }

    private function criarCliente(User $user): Cliente
    {
        // Cria a fixture diretamente, sem gerar eventos da API.
        return $user->clientes()->create($this->dadosCliente());
    }

    private function verificarEvento(
        TestHandler $handler,
        TestResponse $resposta,
        string $evento,
        User $user,
        int $clienteId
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
            'usuario_id' => (int) $user->id,
            'recurso_id' => $clienteId,
            'request_id' => $requestId,
        ], $registro->context);
        $this->assertSame([], $registro->extra);

        // Alem da lista exata de campos, verifica a saida formatada.
        $conteudo = (new LineFormatter())->format($registro);
        foreach ([
            'CLIENTE_FICTICIO_AUDIT',
            'ENDERECO_FICTICIO_AUDIT',
            'COMPLEMENTO_FICTICIO_AUDIT',
            'BAIRRO_FICTICIO_AUDIT',
            'CIDADE_FICTICIA_AUDIT',
            '1900000000',
            '19000000000',
            'cliente.audit@example.com',
            'ALTERACAO_FICTICIA_AUDIT',
            $user->email,
        ] as $dado) {
            $this->assertStringNotContainsString($dado, $conteudo);
        }
    }

    private function capturarEstado(): array
    {
        return DB::table('clientes')->orderBy('id')->get()
            ->map(fn ($registro) => (array) $registro)->all();
    }

    public function test_criacao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        $user = $this->autenticar();

        $resposta = $this->postJson('/api/clientes', $this->dadosCliente())
            ->assertCreated();
        $id = (int) $resposta->json('id');

        $this->assertDatabaseHas('clientes', [
            'id' => $id,
            'user_id' => $user->id,
            'nome' => 'CLIENTE_FICTICIO_AUDIT',
        ]);
        $this->verificarEvento($handler, $resposta, 'cliente.store', $user, $id);
    }

    public function test_atualizacao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        $user = $this->autenticar();
        $cliente = $this->criarCliente($user);

        $resposta = $this->patchJson('/api/clientes/'.$cliente->id, [
            'nome' => 'ALTERACAO_FICTICIA_AUDIT',
        ])->assertOk();

        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->id,
            'nome' => 'ALTERACAO_FICTICIA_AUDIT',
        ]);
        $this->verificarEvento($handler, $resposta, 'cliente.update', $user, (int) $cliente->id);
    }

    public function test_exclusao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        $user = $this->autenticar();
        $cliente = $this->criarCliente($user);

        $resposta = $this->deleteJson('/api/clientes/'.$cliente->id)->assertOk();
        $this->assertDatabaseMissing('clientes', ['id' => $cliente->id]);
        $this->verificarEvento($handler, $resposta, 'cliente.destroy', $user, (int) $cliente->id);
    }

    public static function operacoesComFalha(): array
    {
        return [
            'criacao' => ['store', 'creating'],
            'atualizacao' => ['update', 'updating'],
            'exclusao' => ['destroy', 'deleting'],
        ];
    }

    #[DataProvider('operacoesComFalha')]
    public function test_falha_antes_da_escrita_nao_registra_sucesso(string $operacao, string $evento): void
    {
        $handler = $this->configurarHandler();
        $user = $this->autenticar();
        $cliente = $operacao === 'store' ? null : $this->criarCliente($user);
        $estado = $this->capturarEstado();
        $dispatcher = Cliente::getEventDispatcher();
        $this->assertNotNull($dispatcher);
        Cliente::setEventDispatcher(clone $dispatcher);
        $falhaExecutada = false;

        try {
            // O Controller atual nao possui transacoes explicitas.
            // Simula falha antes da escrita, nao um rollback posterior.
            Cliente::$evento(function () use (&$falhaExecutada): void {
                $falhaExecutada = true;
                throw new RuntimeException('FALHA_FICTICIA_AUDIT_CLIENTE');
            });

            $resposta = match ($operacao) {
                'store' => $this->postJson('/api/clientes', $this->dadosCliente()),
                'update' => $this->patchJson('/api/clientes/'.$cliente->id, [
                    'nome' => 'ALTERACAO_FICTICIA_AUDIT',
                ]),
                'destroy' => $this->deleteJson('/api/clientes/'.$cliente->id),
            };
        } finally {
            Cliente::setEventDispatcher($dispatcher);
        }

        $resposta->assertStatus(500);
        $this->assertTrue($falhaExecutada);
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public function test_cliente_vinculado_nao_registra_exclusao(): void
    {
        $handler = $this->configurarHandler();
        $user = $this->autenticar();
        $cliente = $this->criarCliente($user);

        // Fixture de APR com o mesmo proprietario do cliente.
        $apr = $user->aprs()->create([
            'cliente_id' => $cliente->id,
            'local' => 'Local ficticio',
            'atividade' => 'Atividade ficticia',
            'responsavel_nome' => 'Responsavel ficticio',
            'responsavel_crea' => null,
            'data_emissao' => '2026-11-30',
        ]);

        $this->deleteJson('/api/clientes/'.$cliente->id)->assertStatus(409);
        $this->assertDatabaseHas('clientes', ['id' => $cliente->id]);
        $this->assertDatabaseHas('aprs', ['id' => $apr->id, 'cliente_id' => $cliente->id]);
        $this->assertSame([], $handler->getRecords());
    }

    public static function operacoesDeOutroUsuario(): array
    {
        return ['atualizacao' => ['PATCH'], 'exclusao' => ['DELETE']];
    }

    #[DataProvider('operacoesDeOutroUsuario')]
    public function test_cliente_alheio_nao_registra_sucesso(string $metodo): void
    {
        $handler = $this->configurarHandler();
        $cliente = $this->criarCliente(User::factory()->create());
        $this->autenticar();
        $estado = $this->capturarEstado();

        $this->json($metodo, '/api/clientes/'.$cliente->id, $metodo === 'PATCH'
            ? ['nome' => 'ALTERACAO_FICTICIA_AUDIT']
            : [])->assertNotFound();

        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public function test_cadastro_invalido_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();
        $this->autenticar();

        $this->postJson('/api/clientes', [])->assertUnprocessable();
        $this->assertDatabaseCount('clientes', 0);
        $this->assertSame([], $handler->getRecords());
    }

    public function test_atualizacao_invalida_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();
        $cliente = $this->criarCliente($this->autenticar());
        $estado = $this->capturarEstado();

        $this->patchJson('/api/clientes/'.$cliente->id, [
            'email' => 'email-invalido',
        ])->assertUnprocessable();

        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public function test_consultas_nao_geram_eventos_de_alteracao(): void
    {
        $handler = $this->configurarHandler();
        $cliente = $this->criarCliente($this->autenticar());

        $this->getJson('/api/clientes')->assertOk();
        $this->getJson('/api/clientes/'.$cliente->id)->assertOk();
        $this->assertSame([], $handler->getRecords());
    }

    public function test_requisicao_sem_autenticacao_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();

        $this->postJson('/api/clientes', $this->dadosCliente())->assertUnauthorized();
        $this->assertDatabaseCount('clientes', 0);
        $this->assertSame([], $handler->getRecords());
    }

    #[DataProvider('operacoesComFalha')]
    public function test_cancelamento_pelo_model_nao_indica_sucesso(string $operacao, string $evento): void
    {
        $handler = $this->configurarHandler();
        $user = $this->autenticar();
        $cliente = $operacao === 'store' ? null : $this->criarCliente($user);
        $estado = $this->capturarEstado();
        $dispatcher = Cliente::getEventDispatcher();
        $this->assertNotNull($dispatcher);
        Cliente::setEventDispatcher(clone $dispatcher);
        $executado = false;

        try {
            Cliente::$evento(function () use (&$executado): bool {
                $executado = true;
                return false;
            });

            $resposta = match ($operacao) {
                'store' => $this->postJson('/api/clientes', $this->dadosCliente()),
                'update' => $this->patchJson('/api/clientes/'.$cliente->id, [
                    'nome' => 'ALTERACAO_FICTICIA_AUDIT',
                ]),
                'destroy' => $this->deleteJson('/api/clientes/'.$cliente->id),
            };
        } finally {
            Cliente::setEventDispatcher($dispatcher);
        }

        $this->assertTrue($executado, 'O evento de cancelamento deve ser executado.');
        $resposta->assertStatus(500);
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }
}