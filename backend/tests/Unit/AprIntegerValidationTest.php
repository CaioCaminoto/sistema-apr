<?php

namespace Tests\Unit;

use App\Http\Requests\StoreAprRequest;
use App\Http\Requests\UpdateAprRequest;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Exists;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AprIntegerValidationTest extends TestCase
{
    /**
     * Define os campos numericos que precisam
     * respeitar o contrato de validacao.
     */
    public static function valoresInteiros(): iterable
    {
        $campos = [
            'cliente na criacao' => [
                StoreAprRequest::class,
                'cliente_id',
            ],

            'cliente na atualizacao' => [
                UpdateAprRequest::class,
                'cliente_id',
            ],

            'etapa na criacao' => [
                StoreAprRequest::class,
                'etapas.*.numero_etapa',
            ],

            'etapa na atualizacao' => [
                UpdateAprRequest::class,
                'etapas.*.numero_etapa',
            ],

            'versao na atualizacao' => [
                UpdateAprRequest::class,
                'versao',
            ],
        ];

        $valores = [
            'inteiro valido' => [1, true],
            'string numerica valida' => ['1', true],
            'booleano verdadeiro' => [true, false],
            'booleano falso' => [false, false],
            'float inteiro' => [1.0, false],
            'float decimal' => [1.5, false],
            'string decimal' => ['1.0', false],
            'zero' => [0, false],
            'numero negativo' => [-1, false],
        ];

        foreach ($campos as $contexto => [$classe, $campo]) {

            foreach ($valores as $nome => [$valor, $esperado]) {

                yield "{$contexto} - {$nome}" => [
                    $classe,
                    $campo,
                    $valor,
                    $esperado,
                ];
            }

            // Preserva a numeracao automatica das etapas.
            yield "{$contexto} - valor nulo" => [
                $classe,
                $campo,
                null,
                $campo === 'etapas.*.numero_etapa',
            ];

            // Limite INTEGER utilizado pelo PostgreSQL.
            if ($campo !== 'cliente_id') {

                yield "{$contexto} - limite maximo" => [
                    $classe,
                    $campo,
                    2147483647,
                    true,
                ];

                yield "{$contexto} - acima do limite" => [
                    $classe,
                    $campo,
                    2147483648,
                    false,
                ];
            }
        }
    }

    /**
     * Verifica os tipos e limites numericos
     * diretamente nas regras dos Form Requests.
     */
    #[DataProvider('valoresInteiros')]
    public function test_valida_valores_inteiros(
        string $classeRequest,
        string $campo,
        mixed $valor,
        bool $esperado
    ): void {
        $usuario = new User();

        $usuario->setRawAttributes([
            'id' => 1,
        ]);

        $request = new $classeRequest();

        $request->setUserResolver(
            fn () => $usuario
        );

        $regras = $request->rules();

        // Remove somente a consulta de existencia
        // para testar os tipos sem acessar o banco.
        $regrasCampo = array_values(
            array_filter(
                $regras[$campo],
                static fn ($regra): bool =>
                    !($regra instanceof Exists)
            )
        );

        // Preserva a estrutura das etapas.
        if ($campo === 'etapas.*.numero_etapa') {

            $dados = [
                'etapas' => [
                    [
                        'numero_etapa' => $valor,
                    ],
                ],
            ];

        } else {

            $dados = [
                $campo => $valor,
            ];
        }

        $validator = Validator::make(
            $dados,
            [
                $campo => $regrasCampo,
            ]
        );

        $this->assertSame(
            $esperado,
            $validator->passes(),
            sprintf(
                'Resultado inesperado para %s com valor %s do tipo %s.',
                $campo,
                var_export($valor, true),
                get_debug_type($valor)
            )
        );
    }
}