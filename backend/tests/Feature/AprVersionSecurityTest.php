<?php

namespace Tests\Feature;

use App\Models\Apr;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AprVersionSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const VERSAO_MAXIMA = 2147483647;

    /**
     * Prepara os dados validos para criacao de uma APR.
     */
    private function prepararDadosApr(): array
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

        return [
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
        ];
    }

    /**
     * Cria uma APR valida utilizando a API.
     */
    private function criarApr(): array
    {
        return $this->postJson(
            '/api/aprs',
            $this->prepararDadosApr()
        )
            ->assertCreated()
            ->assertJsonPath('versao', 1)
            ->json();
    }

    /**
     * TESTE 01
     *
     * Rejeita valores invalidos de versionamento.
     */
    public function test_rejeita_versoes_invalidas(): void
    {
        $apr = $this->criarApr();

        $versoesInvalidas = [
            0,
            -1,
            1.5,
            'invalido',
            null,
            [],
            self::VERSAO_MAXIMA + 1,
        ];

        foreach ($versoesInvalidas as $versao) {

            $this->patchJson(
                "/api/aprs/{$apr['id']}",
                [
                    'versao' => $versao,
                    'local' => 'Alteracao Invalida',
                ]
            )
                ->assertUnprocessable()
                ->assertJsonValidationErrors([
                    'versao',
                ]);
        }

        // Nenhuma tentativa pode modificar a APR.
        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'versao' => 1,
            'local' => 'Local Original',
        ]);
    }

    /**
     * TESTE 02
     *
     * O usuario nao pode determinar a versao
     * inicial de uma APR durante sua criacao.
     */
    public function test_criacao_ignora_versao_manipulada(): void
    {
        $dados = $this->prepararDadosApr();

        // Tenta definir uma versao arbitraria.
        $dados['versao'] = 999999;

        $response = $this->postJson(
            '/api/aprs',
            $dados
        );

        $response
            ->assertCreated()
            ->assertJsonPath('versao', 1);

        $this->assertDatabaseHas('aprs', [
            'id' => $response->json('id'),
            'versao' => 1,
        ]);
    }

    /**
     * TESTE 03
     *
     * Impede que uma edicao desatualizada
     * sobrescreva etapas e executantes.
     */
    public function test_conflito_preserva_relacionamentos(): void
    {
        $apr = $this->criarApr();

        $url = "/api/aprs/{$apr['id']}";

        // Primeira atualizacao: versao correta.
        $this->patchJson($url, [
            'versao' => 1,

            'etapas' => [
                [
                    'numero_etapa' => 1,
                    'descricao' => 'Etapa Atualizada',
                    'riscos_envolvidos' => 'Risco Atualizado',
                    'medidas_controle' => 'Medida Atualizada',
                ],
            ],

            'executantes' => [
                [
                    'nome' => 'Executante Atualizado',
                    'funcao' => 'Tecnico',
                    'matricula' => null,
                ],
            ],
        ])
            ->assertOk()
            ->assertJsonPath('versao', 2);

        // Segunda atualizacao: versao desatualizada.
        $this->patchJson($url, [
            'versao' => 1,

            'etapas' => [
                [
                    'numero_etapa' => 1,
                    'descricao' => 'Etapa Desatualizada',
                    'riscos_envolvidos' => 'Risco Desatualizado',
                    'medidas_controle' => 'Medida Desatualizada',
                ],
            ],

            'executantes' => [
                [
                    'nome' => 'Executante Desatualizado',
                    'funcao' => 'Aluno',
                    'matricula' => null,
                ],
            ],
        ])
            ->assertStatus(409);

        // Preserva a versao correta.
        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'versao' => 2,
        ]);

        // Preserva as etapas atualizadas.
        $this->assertDatabaseHas('etapa_aprs', [
            'apr_id' => $apr['id'],
            'descricao' => 'Etapa Atualizada',
        ]);

        $this->assertDatabaseMissing('etapa_aprs', [
            'apr_id' => $apr['id'],
            'descricao' => 'Etapa Desatualizada',
        ]);

        // Preserva os executantes atualizados.
        $this->assertDatabaseHas(
            'executante_a_p_r_s',
            [
                'apr_id' => $apr['id'],
                'nome' => 'Executante Atualizado',
            ]
        );

        $this->assertDatabaseMissing(
            'executante_a_p_r_s',
            [
                'apr_id' => $apr['id'],
                'nome' => 'Executante Desatualizado',
            ]
        );

        $this->assertDatabaseCount(
            'etapa_aprs',
            1
        );

        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            1
        );
    }

    /**
     * TESTE 04
     *
     * Impede o estouro do limite de versionamento.
     */
    public function test_limite_maximo_de_versao_e_respeitado(): void
    {
        $apr = $this->criarApr();

        // Simula uma APR que atingiu o limite.
        // Esta alteracao ocorre somente no banco de testes.
        $registro = Apr::query()
            ->findOrFail($apr['id']);

        $registro->versao = self::VERSAO_MAXIMA;

        $registro->save();

        $this->patchJson(
            "/api/aprs/{$apr['id']}",
            [
                'versao' => self::VERSAO_MAXIMA,
                'local' => 'Local Alterado',
            ]
        )
            ->assertStatus(409);

        // Preserva a versao e os dados originais.
        $this->assertDatabaseHas('aprs', [
            'id' => $apr['id'],
            'versao' => self::VERSAO_MAXIMA,
            'local' => 'Local Original',
        ]);

        $this->assertDatabaseCount('aprs', 1);
    }
}
