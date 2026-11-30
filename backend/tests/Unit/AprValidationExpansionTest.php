<?php

namespace Tests\Unit;

use App\Http\Requests\StoreAprRequest;
use App\Http\Requests\UpdateAprRequest;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AprValidationExpansionTest extends TestCase
{
    /**
     * Define os cenarios de expansao das regras.
     */
    public static function listasApr(): iterable
    {
        $requests = [
            'criacao' => StoreAprRequest::class,
            'atualizacao' => UpdateAprRequest::class,
        ];

        $listas = [
            'etapas' => StoreAprRequest::MAX_ETAPAS,
            'executantes' => StoreAprRequest::MAX_EXECUTANTES,
        ];

        foreach ($requests as $operacao => $classe) {

            foreach ($listas as $campo => $limite) {

                yield "{$operacao} - {$campo} no limite" => [
                    $classe,
                    $campo,
                    $limite,
                    true,
                ];

                yield "{$operacao} - {$campo} acima do limite" => [
                    $classe,
                    $campo,
                    $limite + 1,
                    false,
                ];
            }
        }
    }

    /**
     * Garante que listas excessivas nao provoquem
     * a expansao desnecessaria das regras filhas.
     */
    #[DataProvider('listasApr')]
    public function test_controla_expansao_das_regras(
        string $classeRequest,
        string $campo,
        int $quantidade,
        bool $dentroDoLimite
    ): void {
        $usuario = new User();

        $usuario->setRawAttributes([
            'id' => 1,
        ]);

        $registro = match ($campo) {

            'etapas' => [
                'descricao' => 'Descricao de teste',
                'riscos_envolvidos' => 'Risco de teste',
                'medidas_controle' => 'Controle de teste',
            ],

            'executantes' => [
                'nome' => 'Executante de teste',
                'funcao' => 'Funcao de teste',
            ],
        };

        $dados = [
            $campo => array_fill(
                0,
                $quantidade,
                $registro
            ),
        ];

        $request = new $classeRequest();

        $request->setUserResolver(
            fn () => $usuario
        );

        // Disponibiliza os dados antes de obter as regras.
        $request->replace($dados);

        $regras = array_filter(
            $request->rules(),
            static fn (string $atributo): bool =>
                $atributo === $campo
                || str_starts_with(
                    $atributo,
                    $campo . '.'
                ),
            ARRAY_FILTER_USE_KEY
        );

        $validator = Validator::make(
            $dados,
            $regras
        );

        $this->assertSame(
            $dentroDoLimite,
            $validator->passes()
        );

        $regrasFilhas = array_filter(
            array_keys($validator->getRules()),
            static fn (string $atributo): bool =>
                str_starts_with(
                    $atributo,
                    $campo . '.'
                )
        );

        if ($dentroDoLimite) {

            // Listas validas devem continuar sendo
            // verificadas individualmente.
            $this->assertNotEmpty($regrasFilhas);

        } else {

            // O limite deve continuar sendo aplicado.
            $this->assertArrayHasKey(
                $campo,
                $validator->errors()->toArray()
            );

            // Nenhuma regra filha deve ser expandida.
            $this->assertEmpty(
                $regrasFilhas,
                'Foram expandidas regras de uma lista excessiva.'
            );
        }
    }
}