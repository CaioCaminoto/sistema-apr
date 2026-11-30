<?php

namespace Tests\Feature;

use App\Models\Apr;
use App\Models\EtapaApr;
use App\Models\ExecutanteApr;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use RuntimeException;
use Tests\TestCase;

class AprTransactionTest extends TestCase
{
    use RefreshDatabase;

    private const ERRO_SIMULADO =
        'FALHA_INTERNA_SIMULADA_NA_TRANSACAO';

    /**
     * Cria um usuario autenticado e um cliente ficticio.
     */
    private function prepararCliente(): int
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $cliente = $user->clientes()->create([
            'nome' => 'Cliente de Teste',
            'endereco' => 'Rua de Teste',
            'numero' => '100',
            'bairro' => 'Centro',
            'cidade' => 'Americana',
            'estado' => 'SP',
            'tel_celular' => '19900000000',
        ]);

        return $cliente->id;
    }

    /**
     * Retorna dados validos para criacao ou atualizacao.
     */
    private function dadosApr(
        int $clienteId,
        string $prefixo = 'Original'
    ): array {

        return [
            'cliente_id' => $clienteId,
            'local' => $prefixo . ' - Local',
            'atividade' => $prefixo . ' - Atividade',
            'responsavel_nome' => 'Responsavel de Teste',
            'responsavel_crea' => null,
            'data_emissao' => '2026-11-30',

            'etapas' => [
                [
                    'numero_etapa' => 1,
                    'descricao' => $prefixo . ' - Etapa 1',
                    'riscos_envolvidos' => 'Texto de teste',
                    'medidas_controle' => 'Texto de teste',
                ],
                [
                    'numero_etapa' => 2,
                    'descricao' => $prefixo . ' - Etapa 2',
                    'riscos_envolvidos' => 'Texto de teste',
                    'medidas_controle' => 'Texto de teste',
                ],
            ],

            'executantes' => [
                [
                    'nome' => $prefixo . ' - Executante 1',
                    'funcao' => 'Aluno',
                    'matricula' => null,
                ],
                [
                    'nome' => $prefixo . ' - Executante 2',
                    'funcao' => 'Aluno',
                    'matricula' => null,
                ],
            ],
        ];
    }

    /**
     * Cria uma APR completa para testes de atualizacao.
     */
    private function criarApr(int $clienteId): array
    {
        return $this->postJson(
            '/api/aprs',
            $this->dadosApr($clienteId)
        )
            ->assertCreated()
            ->json();
    }

    /**
     * Captura o conteudo integral das tabelas da APR.
     *
     * Inclui identificadores, relacionamentos,
     * textos e timestamps.
     */
    private function capturarEstado(): array
    {
        $estado = [];

        foreach ([
            'aprs',
            'etapa_aprs',
            'executante_a_p_r_s',
        ] as $tabela) {

            $estado[$tabela] = DB::table($tabela)
                ->orderBy('id')
                ->get()
                ->map(fn ($registro) => (array) $registro)
                ->all();
        }

        return $estado;
    }

    /**
     * Simula uma falha na segunda gravacao de um Model.
     *
     * Confirma que a operacao chegou ao banco antes
     * de verificar o rollback.
     */
    private function simularFalha(
        string $modelo,
        callable $requisicao,
        array $estadoEsperado
    ): TestResponse {

        $dispatcherOriginal = Apr::getEventDispatcher();

        $this->assertNotNull($dispatcherOriginal);

        // Isola os eventos utilizados neste teste.
        Apr::setEventDispatcher(
            clone $dispatcherOriginal
        );

        $tentativas = 0;

        $estadoDuranteFalha = null;

        try {

            $modelo::creating(
                function () use (
                    &$tentativas,
                    &$estadoDuranteFalha
                ): void {

                    $tentativas++;

                    if ($tentativas !== 2) {
                        return;
                    }

                    // Registra o estado do banco antes da falha.
                    $estadoDuranteFalha = [
                        'aprs' => DB::table('aprs')->count(),

                        'etapas' => DB::table(
                            'etapa_aprs'
                        )->count(),

                        'executantes' => DB::table(
                            'executante_a_p_r_s'
                        )->count(),

                        'local' => DB::table('aprs')
                            ->value('local'),
                    ];

                    throw new RuntimeException(
                        self::ERRO_SIMULADO
                    );
                }
            );

            $response = $requisicao();

        } finally {

            // Restaura os eventos originais do Eloquent.
            Apr::setEventDispatcher(
                $dispatcherOriginal
            );
        }

        $this->assertSame(
            2,
            $tentativas,
            'A segunda gravacao deveria ter sido alcancada.'
        );

        $this->assertSame(
            $estadoEsperado,
            $estadoDuranteFalha,
            'O estado anterior ao rollback nao corresponde ao esperado.'
        );

        $response
            ->assertStatus(500)
            ->assertDontSee(self::ERRO_SIMULADO);

        return $response;
    }

    /**
     * Confirma que nenhuma APR incompleta permaneceu.
     */
    private function assertNenhumaAprCriada(): void
    {
        $this->assertDatabaseCount('aprs', 0);

        $this->assertDatabaseCount('etapa_aprs', 0);

        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            0
        );
    }

    /**
     * TESTE 01
     * Reverte a criacao quando a segunda etapa falha.
     */
    public function test_rollback_na_criacao_das_etapas(): void
    {
        $clienteId = $this->prepararCliente();

        $dados = $this->dadosApr($clienteId);

        $this->simularFalha(
            EtapaApr::class,

            fn () => $this->postJson(
                '/api/aprs',
                $dados
            ),

            [
                'aprs' => 1,
                'etapas' => 1,
                'executantes' => 0,
                'local' => 'Original - Local',
            ]
        );

        $this->assertNenhumaAprCriada();

        $this->assertDatabaseHas('clientes', [
            'id' => $clienteId,
        ]);

        $this->assertDatabaseCount('users', 1);
    }

    /**
     * TESTE 02
     * Reverte a criacao quando o segundo executante falha.
     */
    public function test_rollback_na_criacao_dos_executantes(): void
    {
        $clienteId = $this->prepararCliente();

        $dados = $this->dadosApr($clienteId);

        $this->simularFalha(
            ExecutanteApr::class,

            fn () => $this->postJson(
                '/api/aprs',
                $dados
            ),

            [
                'aprs' => 1,
                'etapas' => 2,
                'executantes' => 1,
                'local' => 'Original - Local',
            ]
        );

        $this->assertNenhumaAprCriada();

        $this->assertDatabaseHas('clientes', [
            'id' => $clienteId,
        ]);

        $this->assertDatabaseCount('users', 1);
    }

    /**
     * TESTE 03
     * Preserva os dados originais quando
     * a substituicao das etapas falha.
     */
    public function test_rollback_na_atualizacao_das_etapas(): void
    {
        $clienteId = $this->prepararCliente();

        $apr = $this->criarApr($clienteId);

        $estadoOriginal = $this->capturarEstado();

        $dados = $this->dadosApr(
            $clienteId,
            'Atualizado'
        );

        $dados['versao'] = $apr['versao'];

        $this->simularFalha(
            EtapaApr::class,

            fn () => $this->patchJson(
                "/api/aprs/{$apr['id']}",
                $dados
            ),

            [
                'aprs' => 1,
                'etapas' => 1,
                'executantes' => 2,
                'local' => 'Atualizado - Local',
            ]
        );

        // Todos os dados devem voltar ao estado anterior.
        $this->assertSame(
            $estadoOriginal,
            $this->capturarEstado()
        );
    }

    /**
     * TESTE 04
     * Preserva os dados originais quando
     * a substituicao dos executantes falha.
     */
    public function test_rollback_na_atualizacao_dos_executantes(): void
    {
        $clienteId = $this->prepararCliente();

        $apr = $this->criarApr($clienteId);

        $estadoOriginal = $this->capturarEstado();

        $dados = $this->dadosApr(
            $clienteId,
            'Atualizado'
        );

        $dados['versao'] = $apr['versao'];

        $this->simularFalha(
            ExecutanteApr::class,

            fn () => $this->patchJson(
                "/api/aprs/{$apr['id']}",
                $dados
            ),

            [
                'aprs' => 1,
                'etapas' => 2,
                'executantes' => 1,
                'local' => 'Atualizado - Local',
            ]
        );

        // Inclui a restauracao das etapas anteriores.
        $this->assertSame(
            $estadoOriginal,
            $this->capturarEstado()
        );
    }

    /**
     * TESTE 05
     * Confirma uma atualizacao completa sem falhas.
     */
    public function test_atualizacao_completa_sem_falhas(): void
    {
        $clienteId = $this->prepararCliente();

        $apr = $this->criarApr($clienteId);

        $dados = $this->dadosApr(
            $clienteId,
            'Atualizado'
        );

        $dados['versao'] = $apr['versao'];

        $this->patchJson(
            "/api/aprs/{$apr['id']}",
            $dados
        )
            ->assertOk()
            ->assertJsonPath(
                'local',
                'Atualizado - Local'
            )
            ->assertJsonCount(2, 'etapas')
            ->assertJsonCount(2, 'executantes');

        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'local' => 'Atualizado - Local',
            'atividade' => 'Atualizado - Atividade',
        ]);

        foreach ([1, 2] as $numero) {

            $this->assertDatabaseHas('etapa_aprs', [
                'apr_id' => $apr['id'],
                'numero_etapa' => $numero,
                'descricao' =>
                    'Atualizado - Etapa ' . $numero,
            ]);

            $this->assertDatabaseHas(
                'executante_a_p_r_s',
                [
                    'apr_id' => $apr['id'],
                    'nome' =>
                        'Atualizado - Executante ' . $numero,
                ]
            );

            $this->assertDatabaseMissing('etapa_aprs', [
                'apr_id' => $apr['id'],
                'descricao' =>
                    'Original - Etapa ' . $numero,
            ]);

            $this->assertDatabaseMissing(
                'executante_a_p_r_s',
                [
                    'apr_id' => $apr['id'],
                    'nome' =>
                        'Original - Executante ' . $numero,
                ]
            );
        }

        $this->assertDatabaseCount('aprs', 1);

        $this->assertDatabaseCount('etapa_aprs', 2);

        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            2
        );
    }
}