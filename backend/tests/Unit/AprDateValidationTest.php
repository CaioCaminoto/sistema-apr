<?php

namespace Tests\Unit;

use App\Http\Requests\StoreAprRequest;
use App\Http\Requests\UpdateAprRequest;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AprDateValidationTest extends TestCase
{
    /**
     * Datas utilizadas na criacao e atualizacao
     * de uma APR.
     */
    public static function datasEmissao(): array
    {
        return [
            'criacao com ano zero' => [
                StoreAprRequest::class,
                '0000-01-01',
                false,
            ],

            'atualizacao com ano zero' => [
                UpdateAprRequest::class,
                '0000-01-01',
                false,
            ],

            'criacao com data valida' => [
                StoreAprRequest::class,
                '2026-11-30',
                true,
            ],

            'atualizacao com data valida' => [
                UpdateAprRequest::class,
                '2026-11-30',
                true,
            ],

            'criacao com ano bissexto' => [
                StoreAprRequest::class,
                '2024-02-29',
                true,
            ],

            'atualizacao com ano bissexto' => [
                UpdateAprRequest::class,
                '2024-02-29',
                true,
            ],

            'criacao com data inexistente' => [
                StoreAprRequest::class,
                '2026-02-29',
                false,
            ],

            'atualizacao com data inexistente' => [
                UpdateAprRequest::class,
                '2026-02-29',
                false,
            ],

            'criacao com formato invalido' => [
                StoreAprRequest::class,
                '30/11/2026',
                false,
            ],

            'atualizacao com formato invalido' => [
                UpdateAprRequest::class,
                '30/11/2026',
                false,
            ],
        ];
    }

    /**
     * Verifica isoladamente as regras de
     * validacao da data de emissao.
     */
    #[DataProvider('datasEmissao')]
    public function test_valida_data_de_emissao(
        string $classeRequest,
        string $data,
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

        $validator = Validator::make(
            [
                'data_emissao' => $data,
            ],
            [
                'data_emissao' =>
                    $regras['data_emissao'],
            ]
        );

        $this->assertSame(
            $esperado,
            $validator->passes(),
            "Resultado inesperado para a data {$data}."
        );
    }
}