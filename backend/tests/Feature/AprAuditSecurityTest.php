<?php

namespace Tests\Feature;

use App\Models\Apr;
use App\Models\EtapaApr;
use App\Models\ExecutanteApr;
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

class AprAuditSecurityTest extends TestCase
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
        // Preserva os processadores do canal real e substitui sua saida.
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

    private function prepararUsuario(): array
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $cliente = $user->clientes()->create([
            'nome' => 'CLIENTE_FICTICIO_AUDIT_APR',
            'endereco' => 'Rua de Teste',
            'numero' => '100',
            'bairro' => 'Centro',
            'cidade' => 'Americana',
            'estado' => 'SP',
            'tel_celular' => '19900000000',
        ]);

        return [$user, (int) $cliente->id];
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

    private function criarApr(int $clienteId): array
    {
        return $this->postJson('/api/aprs', $this->dadosApr($clienteId))
            ->assertCreated()
            ->json();
    }

    private function verificarEvento(
        TestHandler $handler,
        TestResponse $resposta,
        string $evento,
        User $user,
        int $aprId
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
            'recurso_id' => $aprId,
            'request_id' => $requestId,
        ], $registro->context);
        $this->assertSame([], $registro->extra);

        $conteudo = (new LineFormatter())->format($registro);
        foreach ([
            'CLIENTE_FICTICIO_AUDIT_APR',
            'LOCAL_FICTICIO_AUDIT_APR',
            'ATIVIDADE_FICTICIA_AUDIT_APR',
            'RESPONSAVEL_FICTICIO_AUDIT_APR',
            'ETAPA_FICTICIA_AUDIT_APR',
            'RISCO_FICTICIO_AUDIT_APR',
            'MEDIDA_FICTICIA_AUDIT_APR',
            'EXECUTANTE_FICTICIO_AUDIT_APR',
            'ALTERACAO_FICTICIA_AUDIT_APR',
            $user->email,
        ] as $dado) {
            $this->assertStringNotContainsString($dado, $conteudo);
        }
    }

    private function capturarEstado(): array
    {
        $estado = [];
        foreach (['aprs', 'etapa_aprs', 'executante_a_p_r_s'] as $tabela) {
            $estado[$tabela] = DB::table($tabela)
                ->orderBy('id')->get()->map(fn ($registro) => (array) $registro)->all();
        }
        return $estado;
    }

    public function test_criacao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        [$user, $clienteId] = $this->prepararUsuario();

        $resposta = $this->postJson('/api/aprs', $this->dadosApr($clienteId))
            ->assertCreated();
        $id = (int) $resposta->json('id');
        $this->assertDatabaseHas('aprs', ['id' => $id, 'user_id' => $user->id]);
        $this->verificarEvento($handler, $resposta, 'apr.store', $user, $id);
    }

    public function test_atualizacao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        [$user, $clienteId] = $this->prepararUsuario();
        $apr = $this->criarApr($clienteId);
        $handler->clear();

        $resposta = $this->patchJson('/api/aprs/'.$apr['id'], [
            'versao' => 1,
            'local' => 'ALTERACAO_FICTICIA_AUDIT_APR',
        ])->assertOk()->assertJsonPath('versao', 2);

        $this->assertDatabaseHas('aprs', ['id' => $apr['id'], 'versao' => 2]);
        $this->verificarEvento($handler, $resposta, 'apr.update', $user, (int) $apr['id']);
    }

    public function test_exclusao_registra_evento(): void
    {
        $handler = $this->configurarHandler();
        [$user, $clienteId] = $this->prepararUsuario();
        $apr = $this->criarApr($clienteId);
        $handler->clear();

        $resposta = $this->deleteJson('/api/aprs/'.$apr['id'])->assertOk();
        $this->assertDatabaseMissing('aprs', ['id' => $apr['id']]);
        $this->verificarEvento($handler, $resposta, 'apr.destroy', $user, (int) $apr['id']);
    }

    public static function operacoesComFalha(): array
    {
        return [
            'criacao' => ['store', 'created'],
            'atualizacao' => ['update', 'updated'],
            'exclusao' => ['destroy', 'deleted'],
        ];
    }

    #[DataProvider('operacoesComFalha')]
    public function test_rollback_nao_registra_sucesso(string $operacao, string $evento): void
    {
        $handler = $this->configurarHandler();
        [, $clienteId] = $this->prepararUsuario();
        $apr = $operacao === 'store' ? null : $this->criarApr($clienteId);
        $handler->clear();
        $estadoOriginal = $this->capturarEstado();
        $dispatcher = Apr::getEventDispatcher();
        $this->assertNotNull($dispatcher);
        Apr::setEventDispatcher(clone $dispatcher);
        $falhaExecutada = false;

        try {
            // Eventos apos a escrita, mas antes do fim da transacao.
            Apr::$evento(function () use (&$falhaExecutada): void {
                $falhaExecutada = true;
                throw new RuntimeException('FALHA_FICTICIA_AUDIT_APR');
            });

            $resposta = match ($operacao) {
                'store' => $this->postJson('/api/aprs', $this->dadosApr($clienteId)),
                'update' => $this->patchJson('/api/aprs/'.$apr['id'], [
                    'versao' => 1, 'local' => 'ALTERACAO_FICTICIA_AUDIT_APR',
                ]),
                'destroy' => $this->deleteJson('/api/aprs/'.$apr['id']),
            };
        } finally {
            Apr::setEventDispatcher($dispatcher);
        }

        $resposta->assertStatus(500);
        $this->assertTrue($falhaExecutada);
        $this->assertSame($estadoOriginal, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public function test_conflito_de_versao_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();
        [, $clienteId] = $this->prepararUsuario();
        $apr = $this->criarApr($clienteId);
        $this->patchJson('/api/aprs/'.$apr['id'], [
            'versao' => 1, 'local' => 'ALTERACAO_FICTICIA_AUDIT_APR',
        ])->assertOk();
        $handler->clear();
        $estado = $this->capturarEstado();

        $this->patchJson('/api/aprs/'.$apr['id'], [
            'versao' => 1, 'local' => 'Outra alteracao ficticia',
        ])->assertStatus(409);

        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public static function operacoesDeOutroUsuario(): array
    {
        return ['atualizacao' => ['PATCH'], 'exclusao' => ['DELETE']];
    }

    #[DataProvider('operacoesDeOutroUsuario')]
    public function test_acesso_a_apr_alheia_nao_registra_sucesso(string $metodo): void
    {
        $handler = $this->configurarHandler();
        [, $clienteId] = $this->prepararUsuario();
        $apr = $this->criarApr($clienteId);
        $handler->clear();
        $estado = $this->capturarEstado();
        Sanctum::actingAs(User::factory()->create());

        $this->json($metodo, '/api/aprs/'.$apr['id'], $metodo === 'PATCH'
            ? ['versao' => 1, 'local' => 'ALTERACAO_FICTICIA_AUDIT_APR']
            : [])->assertNotFound();

        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }

    public function test_validacao_invalida_nao_registra_sucesso(): void
    {
        $handler = $this->configurarHandler();
        $this->prepararUsuario();

        $this->postJson('/api/aprs', [])->assertUnprocessable();
        $this->assertDatabaseCount('aprs', 0);
        $this->assertSame([], $handler->getRecords());
    }

    public function test_consultas_nao_geram_eventos_de_alteracao(): void
    {
        $handler = $this->configurarHandler();
        [, $clienteId] = $this->prepararUsuario();
        $apr = $this->criarApr($clienteId);
        $handler->clear();

        $this->getJson('/api/aprs')->assertOk();
        $this->getJson('/api/aprs/'.$apr['id'])->assertOk();
        $this->assertSame([], $handler->getRecords());
    }

    public static function operacoesCanceladas(): array
    {
        return [
            'criacao da APR' => ['store', Apr::class, 'creating'],
            'atualizacao da APR' => ['update', Apr::class, 'updating'],
            'exclusao da APR' => ['destroy', Apr::class, 'deleting'],
            'criacao de etapa' => ['store', EtapaApr::class, 'creating'],
            'criacao de executante' => ['store', ExecutanteApr::class, 'creating'],
            'substituicao de etapa' => ['update', EtapaApr::class, 'creating'],
            'substituicao de executante' => ['update', ExecutanteApr::class, 'creating'],
        ];
    }

    #[DataProvider('operacoesCanceladas')]
    public function test_cancelamento_pelo_model_reverte_operacao_sem_auditoria(
        string $operacao,
        string $model,
        string $evento
    ): void {
        $handler = $this->configurarHandler();
        [, $clienteId] = $this->prepararUsuario();
        $apr = $operacao === 'store' ? null : $this->criarApr($clienteId);
        $handler->clear();
        $estado = $this->capturarEstado();
        $dados = $this->dadosApr($clienteId);
        $dados['local'] = 'ALTERACAO_FICTICIA_AUDIT_APR';
        $dados['etapas'][0]['descricao'] = 'ETAPA_ALTERADA_FICTICIA';
        $dados['executantes'][0]['nome'] = 'EXECUTANTE_ALTERADO_FICTICIO';

        if ($operacao === 'update') {
            $dados['versao'] = 1;
        }

        // O dispatcher e compartilhado pelos models do Eloquent.
        // A copia isola o listener de cancelamento dos demais testes.
        $dispatcher = $model::getEventDispatcher();
        $this->assertNotNull($dispatcher);
        $model::setEventDispatcher(clone $dispatcher);
        $executado = false;

        try {
            $model::$evento(function () use (&$executado): bool {
                $executado = true;
                return false;
            });

            $resposta = match ($operacao) {
                'store' => $this->postJson('/api/aprs', $dados),
                'update' => $this->patchJson('/api/aprs/'.$apr['id'], $dados),
                'destroy' => $this->deleteJson('/api/aprs/'.$apr['id']),
            };
        } finally {
            $model::setEventDispatcher($dispatcher);
        }

        $this->assertTrue($executado, 'O evento de cancelamento deve ser executado.');
        $resposta->assertStatus(500);
        // Inclui versao, campos principais, etapas e executantes.
        $this->assertSame($estado, $this->capturarEstado());
        $this->assertSame([], $handler->getRecords());
    }
}