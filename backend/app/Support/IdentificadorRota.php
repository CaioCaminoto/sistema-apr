<?php

namespace App\Support;

final class IdentificadorRota
{
    /**
     * Valida um identificador positivo e rejeita valores invalidos com 404.
     */
    public static function validarOuFalhar(mixed $valor, string $mensagem): int
    {
        $id = filter_var(
            $valor,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

        if ($id === false) {
            abort(404, $mensagem);
        }

        return $id;
    }
}
