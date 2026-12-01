<?php

namespace Tests\Feature;

use App\Models\Apr;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use RuntimeException;
use Tests\TestCase;

class AprDeletionTransactionTest extends TestCase
{
    use RefreshDatabase;

    private const ERRO_SIMULADO =
        'FALHA_SIMULADA_APOS_EXCLUSAO_DA_APR';

    /**
     * Cria uma APR completa para os testes.
     */
    private function criarApr(): array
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

        return $this->postJson('/api/aprs', [
            'cliente_id' => $cliente->id,
            'local' => 'Local de Teste',
            'atividade' => 'Atividade ficticia',
            'responsavel_nome' => 'Responsavel de Teste',
            'responsavel_crea' => null,
            'data_emissao' => '2026-11-30',

            'etapas' => [
                [
                    'numero_etapa' => 1,
                    'descricao' => 'Etapa de Teste',
                    'riscos_envolvidos' => 'Texto de teste',
                    'medidas_controle' => 'Texto de teste',
                ],
            ],

            'executantes' => [
                [
                    'nome' => 'Executante de Teste',
                    'funcao' => 'Aluno',
                    'matricula' => null,
                ],
            ],
        ])
            ->assertCreated()
            ->json();
    }

    /**
     * Captura o estado integral dos registros.
     */
    private function capturarEstado(): array
    {
        $estado = [];

        foreach ([
            'users',
            'clientes',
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
     * TESTE 01
     *
     * Uma falha apos a exclusao deve restaurar
     * a APR e todos os registros dependentes.
     */
    public function test_rollback_apos_exclusao_da_apr(): void
    {
        $apr = $this->criarApr();

        $estadoOriginal = $this->capturarEstado();

        $dispatcherOriginal = Apr::getEventDispatcher();

        $this->assertNotNull($dispatcherOriginal);

        Apr::setEventDispatcher(
            clone $dispatcherOriginal
        );

        $falhaExecutada = false;

        $estadoDuranteFalha = null;

        try {

            // O evento deleted ocorre apos a exclusao.
            Apr::deleted(
                function (Apr $registro) use (
                    $apr,
                    &$falhaExecutada,
                    &$estadoDuranteFalha
                ): void {

                    if ((int) $registro->id !== (int) $apr['id']) {
                        return;
                    }

                    $falhaExecutada = true;

                    // Confirma que os registros foram excluidos
                    // antes da falha simulada.
                    $estadoDuranteFalha = [
                        'aprs' => DB::table('aprs')->count(),

                        'etapas' => DB::table(
                            'etapa_aprs'
                        )->count(),

                        'executantes' => DB::table(
                            'executante_a_p_r_s'
                        )->count(),
                    ];

                    throw new RuntimeException(
                        self::ERRO_SIMULADO
                    );
                }
            );

            $response = $this->deleteJson(
                "/api/aprs/{$apr['id']}"
            );

        } finally {

            Apr::setEventDispatcher(
                $dispatcherOriginal
            );
        }

        $this->assertTrue(
            $falhaExecutada,
            'A falha simulada deveria ter sido executada.'
        );

        $this->assertSame([
            'aprs' => 0,
            'etapas' => 0,
            'executantes' => 0,
        ], $estadoDuranteFalha);

        $response
            ->assertStatus(500)
            ->assertDontSee(self::ERRO_SIMULADO);

        // Verifica se toda a exclusao foi revertida.
        $this->assertSame(
            $estadoOriginal,
            $this->capturarEstado(),
            'A exclusao deveria ter sido revertida.'
        );
    }

    /**
     * TESTE 02
     *
     * Uma exclusao sem falhas deve remover a APR
     * e seus dependentes, preservando o cliente
     * e o usuario proprietario.
     */
    public function test_exclusao_completa_sem_falhas(): void
    {
        $apr = $this->criarApr();

        $this->deleteJson(
            "/api/aprs/{$apr['id']}"
        )->assertOk();

        $this->assertDatabaseMissing('aprs', [
            'id' => $apr['id'],
        ]);

        $this->assertDatabaseMissing('etapa_aprs', [
            'apr_id' => $apr['id'],
        ]);

        $this->assertDatabaseMissing(
            'executante_a_p_r_s',
            [
                'apr_id' => $apr['id'],
            ]
        );

        $this->assertDatabaseHas('clientes', [
            'id' => $apr['cliente_id'],
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $apr['user_id'],
        ]);

        $this->assertDatabaseCount('aprs', 0);

        $this->assertDatabaseCount('etapa_aprs', 0);

        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            0
        );
    }
}
