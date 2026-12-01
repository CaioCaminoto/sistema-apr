<?php

namespace App\Support;

final class CodigoPublicoApr
{
    private const ALFABETO = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /**
     * Gera um candidato a identificador publico no formato APR-XXXX-XXXX.
     * A exclusividade deve ser garantida pelo banco de dados.
     */
    public static function gerar(): string
    {
        $codigo = '';
        $limite = strlen(self::ALFABETO) - 1;

        for ($i = 0; $i < 8; $i++) {
            $codigo .= self::ALFABETO[random_int(0, $limite)];
        }

        return 'APR-'.substr($codigo, 0, 4).'-'.substr($codigo, 4, 4);
    }
}
