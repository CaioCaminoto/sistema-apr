<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AprOptimisticLockingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Prepara uma APR valida para os testes
     * de controle de versao.
     */
    private function criarApr(): array
    {
        $usuario = User::factory()->create();

        Sanctum::actingAs($usuario);

        $cliente = $usuario->clientes()->create([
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
            'local' => 'Local Original',
            'atividade' => 'Atividade Original',
            'responsavel_nome' => 'Responsavel Teste',
            'responsavel_crea' => null,
            'data_emissao' => now()->toDateString(),

            'etapas' => [
                [
                    'numero_etapa' => 1,
                    'descricao' => 'Etapa Original',
                    'riscos_envolvidos' => 'Risco de Teste',
                    'medidas_controle' => 'Medida de Teste',
                ],
            ],

            'executantes' => [
                [
                    'nome' => 'Executante Original',
                    'funcao' => 'Aluno',
                    'matricula' => null,
                ],
            ],
        ])
            ->assertCreated()
            ->json();
    }

    /**
     * TESTE 01
     *
     * Toda APR deve iniciar na versao 1.
     */
    public function test_apr_inicia_com_versao_um(): void
    {
        $apr = $this->criarApr();

        $this->assertArrayHasKey(
            'versao',
            $apr
        );

        $this->assertSame(
            1,
            $apr['versao']
        );

        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'versao' => 1,
        ]);
    }

    /**
     * TESTE 02
     *
     * Uma atualizacao valida deve incrementar
     * a versao da APR.
     */
    public function test_atualizacao_incrementa_versao(): void
    {
        $apr = $this->criarApr();

        $this->patchJson(
            "/api/aprs/{$apr['id']}",
            [
                'versao' => 1,
                'local' => 'Local Atualizado',
            ]
        )
            ->assertOk()
            ->assertJsonPath('versao', 2)
            ->assertJsonPath(
                'local',
                'Local Atualizado'
            );

        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'versao' => 2,
            'local' => 'Local Atualizado',
        ]);
    }

    /**
     * TESTE 03
     *
     * Uma edicao desatualizada nao deve
     * sobrescrever uma alteracao recente.
     */
    public function test_versao_desatualizada_retorna_conflito(): void
    {
        $apr = $this->criarApr();

        $url = "/api/aprs/{$apr['id']}";

        // Simula a primeira aba salvando a APR.
        $this->patchJson($url, [
            'versao' => 1,
            'local' => 'Alteracao da Primeira Aba',
        ])
            ->assertOk();

        // Simula a segunda aba tentando salvar
        // utilizando a mesma versao antiga.
        $this->patchJson($url, [
            'versao' => 1,
            'local' => 'Alteracao Desatualizada',
        ])
            ->assertStatus(409);

        // A primeira alteracao deve permanecer.
        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'local' => 'Alteracao da Primeira Aba',
            'versao' => 2,
        ]);

        $this->assertDatabaseMissing('aprs', [
            'id' => $apr['id'],
            'local' => 'Alteracao Desatualizada',
        ]);
    }

    /**
     * TESTE 04
     *
     * Nao permite ignorar o controle de versao
     * omitindo o campo na requisicao.
     */
    public function test_atualizacao_sem_versao_e_rejeitada(): void
    {
        $apr = $this->criarApr();

        $this->patchJson(
            "/api/aprs/{$apr['id']}",
            [
                'local' => 'Alteracao Sem Versao',
            ]
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'versao',
            ]);

        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'local' => 'Local Original',
        ]);
    }

    /**
     * TESTE 05
     *
     * Alteracoes somente nas etapas tambem
     * devem incrementar a versao da APR.
     */
    public function test_alteracao_de_etapas_incrementa_versao(): void
    {
        $apr = $this->criarApr();

        $this->patchJson(
            "/api/aprs/{$apr['id']}",
            [
                'versao' => 1,

                'etapas' => [
                    [
                        'numero_etapa' => 1,
                        'descricao' => 'Etapa Atualizada',
                        'riscos_envolvidos' => 'Risco Atualizado',
                        'medidas_controle' => 'Medida Atualizada',
                    ],
                ],
            ]
        )
            ->assertOk()
            ->assertJsonPath('versao', 2);

        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'versao' => 2,
            'local' => 'Local Original',
        ]);

        $this->assertDatabaseHas('etapa_aprs', [
            'apr_id' => $apr['id'],
            'descricao' => 'Etapa Atualizada',
        ]);
    }

    /**
     * TESTE 06
     *
     * Alteracoes somente nos executantes
     * tambem devem incrementar a versao.
     */
    public function test_alteracao_de_executantes_incrementa_versao(): void
    {
        $apr = $this->criarApr();

        $this->patchJson(
            "/api/aprs/{$apr['id']}",
            [
                'versao' => 1,

                'executantes' => [
                    [
                        'nome' => 'Executante Atualizado',
                        'funcao' => 'Tecnico',
                        'matricula' => null,
                    ],
                ],
            ]
        )
            ->assertOk()
            ->assertJsonPath('versao', 2);

        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'versao' => 2,
        ]);

        $this->assertDatabaseHas(
            'executante_a_p_r_s',
            [
                'apr_id' => $apr['id'],
                'nome' => 'Executante Atualizado',
            ]
        );
    }
}
