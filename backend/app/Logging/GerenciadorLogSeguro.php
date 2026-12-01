<?php

namespace App\Logging;

use Illuminate\Log\LogManager;

class GerenciadorLogSeguro extends LogManager
{
    /**
     * Aplica a mesma politica de sanitizacao ao fallback automatico.
     * O gerenciador original continua responsavel por criar o handler.
     */
    protected function createEmergencyLogger()
    {
        $logger = parent::createEmergencyLogger();

        // O LogManager registra a excecao de inicializacao logo depois
        // que este metodo retorna. Sanitiza antes dessa primeira escrita.
        (new SanitizarExcecoes())($logger);

        return $logger;
    }
}