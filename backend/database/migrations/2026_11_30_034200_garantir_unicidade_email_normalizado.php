<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Garante a unicidade dos e-mails normalizados.
     */
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if (!in_array($driver, ['pgsql', 'sqlite'], true)) {
            throw new \RuntimeException(
                'Banco de dados nao suportado por esta migration.'
            );
        }

        // Verifica se existem e-mails equivalentes.
        $duplicados = DB::table('users')
            ->selectRaw('LOWER(TRIM(email)) AS email_normalizado')
            ->groupByRaw('LOWER(TRIM(email))')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicados) {
            throw new \RuntimeException(
                'Existem e-mails duplicados apos a normalizacao. '
                . 'A migration foi interrompida.'
            );
        }

        // Cria um indice unico baseado em uma expressao.
        DB::statement("
            CREATE UNIQUE INDEX users_email_normalizado_unique
            ON users (LOWER(TRIM(email)))
        ");
    }

    /**
     * Remove exclusivamente o novo indice.
     */
    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if (!in_array($driver, ['pgsql', 'sqlite'], true)) {
            throw new \RuntimeException(
                'Banco de dados nao suportado por esta migration.'
            );
        }

        DB::statement("
            DROP INDEX users_email_normalizado_unique
        ");
    }
};