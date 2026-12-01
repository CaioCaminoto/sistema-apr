<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AprIntegerHttpValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Define os cenarios de validacao HTTP.
     */
    public static function valoresNumericos(): iterable
    {
        $operacoes = [
            'criacao' => 'POST',
            'atualizacao' => 'PATCH',
        ];

        $valores = [
            'booleano' => [true, false],
            'float inteiro' => [1.0, false],
            'float decimal' => [1.5, false],
            'string numerica' => ['1', true],
            'inteiro valido' => [1, true],
        ];

        foreach ($operacoes as $operacao => $metodo) {

            foreach ($valores as $nome => [$valor, $valido]) {

                yield "{$operacao} - {$nome}" => [
                    $metodo,
                    $valor,
                    $valido,
                ];
            }
        }
    }

    /**
     * Verifica os tipos numericos durante
     * o processamento de requisicoes JSON.
     */
    #[DataProvider('valoresNumericos')]
    public function test_valida_tipos_numericos_via_http(
        string $metodo,
        mixed $valor,
        bool $valido
    ): void {
        $usuario = User::factory()->create();

        $cliente = $usuario->clientes()->make([
            'nome' => 'Cliente de Teste',
            'endereco' => 'Rua de Teste',
            'numero' => '100',
            'bairro' => 'Centro',
            'cidade' => 'Americana',
            'estado' => 'SP',
            'tel_celular' => '19900000000',
            'email' => 'cliente@example.com',
        ]);

        // Define um identificador conhecido no banco de testes.
        $cliente->id = 1;
        $cliente->save();

        Sanctum::actingAs($usuario);

        $dados = [
            'cliente_id' => $valor,
            'local' => 'Local Atualizado',
            'atividade' => 'Atividade de Teste',
            'responsavel_nome' => 'Responsavel de Teste',
            'responsavel_crea' => null,
            'data_emissao' => '2026-11-30',

            'etapas' => [
                [
                    'numero_etapa' => $valor,
                    'descricao' => 'Etapa de Teste',
                    'riscos_envolvidos' => 'Risco de Teste',
                    'medidas_controle' => 'Controle de Teste',
                ],
            ],

            'executantes' => [
                [
                    'nome' => 'Executante de Teste',
                    'funcao' => 'Funcao de Teste',
                    'matricula' => null,
                ],
            ],
        ];

        $uri = '/api/aprs';
        $apr = null;

        if ($metodo === 'PATCH') {

            $apr = $usuario->aprs()->create([
                'cliente_id' => $cliente->id,
                'local' => 'Local Original',
                'atividade' => 'Atividade Original',
                'responsavel_nome' => 'Responsavel de Teste',
                'responsavel_crea' => null,
                'data_emissao' => '2026-11-30',
            ]);

            $apr->etapas()->create([
                'numero_etapa' => 1,
                'descricao' => 'Etapa Original',
                'riscos_envolvidos' => 'Risco Original',
                'medidas_controle' => 'Controle Original',
            ]);

            $apr->executantes()->create([
                'nome' => 'Executante Original',
                'funcao' => 'Funcao Original',
                'matricula' => null,
            ]);

            $uri = "/api/aprs/{$apr->id}";

            $dados['versao'] = $valor;
        }

        // Preserva a diferenca entre 1 e 1.0 no JSON.
        $resposta = $this->call(
            $metodo,
            $uri,
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
            ],
            json_encode(
                $dados,
                JSON_PRESERVE_ZERO_FRACTION
                    | JSON_THROW_ON_ERROR
            )
        );

        if (! $valido) {

            $camposInvalidos = [
                'cliente_id',
                'etapas.0.numero_etapa',
            ];

            if ($metodo === 'PATCH') {
                $camposInvalidos[] = 'versao';
            }

            $resposta
                ->assertUnprocessable()
                ->assertJsonValidationErrors(
                    $camposInvalidos
                );

            if ($metodo === 'POST') {

                $this->assertDatabaseCount('aprs', 0);
                $this->assertDatabaseCount('etapa_aprs', 0);
                $this->assertDatabaseCount(
                    'executante_a_p_r_s',
                    0
                );

            } else {

                $this->assertDatabaseHas('aprs', [
                    'id' => $apr->id,
                    'local' => 'Local Original',
                    'versao' => 1,
                ]);

                $this->assertDatabaseHas('etapa_aprs', [
                    'apr_id' => $apr->id,
                    'descricao' => 'Etapa Original',
                ]);

                $this->assertDatabaseHas(
                    'executante_a_p_r_s',
                    [
                        'apr_id' => $apr->id,
                        'nome' => 'Executante Original',
                    ]
                );
            }

            return;
        }

        // Valores inteiros e strings numericas
        // devem continuar sendo aceitos.
        if ($metodo === 'POST') {

            $resposta->assertCreated();

        } else {

            $resposta->assertOk();
        }

        $aprId = $metodo === 'POST'
            ? $resposta->json('id')
            : $apr->id;

        $this->assertDatabaseHas('aprs', [
            'id' => $aprId,
            'user_id' => $usuario->id,
            'cliente_id' => $cliente->id,
            'local' => 'Local Atualizado',
            'versao' => $metodo === 'POST' ? 1 : 2,
        ]);

        $this->assertDatabaseHas('etapa_aprs', [
            'apr_id' => $aprId,
            'numero_etapa' => 1,
            'descricao' => 'Etapa de Teste',
        ]);

        $this->assertDatabaseHas(
            'executante_a_p_r_s',
            [
                'apr_id' => $aprId,
                'nome' => 'Executante de Teste',
            ]
        );

        $this->assertDatabaseCount('aprs', 1);
        $this->assertDatabaseCount('etapa_aprs', 1);
        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            1
        );
    }
}
