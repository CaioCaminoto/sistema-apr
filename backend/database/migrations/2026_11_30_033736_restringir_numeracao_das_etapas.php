<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Garante a numeracao positiva das etapas.
     */
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        // Verifica os registros existentes.
        $etapasInvalidas = DB::table('etapa_aprs')
            ->where(function ($query) use ($driver) {
                $query->whereNull('numero_etapa')
                    ->orWhere('numero_etapa', '<=', 0);

                if ($driver === 'sqlite') {
                    $query->orWhereRaw(
                        "typeof(numero_etapa) <> 'integer'"
                    );
                }
            })
            ->exists();

        if ($etapasInvalidas) {
            throw new \RuntimeException(
                'Existem etapas com numeracao invalida. '
                . 'A migration foi interrompida.'
            );
        }

        // PostgreSQL: restricao nativa CHECK.
        if ($driver === 'pgsql') {

            DB::statement("
                ALTER TABLE etapa_aprs
                ADD CONSTRAINT etapa_aprs_numero_etapa_check
                CHECK (numero_etapa > 0)
            ");

            return;
        }

        // SQLite: validacao por triggers.
        if ($driver === 'sqlite') {

            DB::unprepared("
                CREATE TRIGGER etapa_aprs_numero_insert_check
                BEFORE INSERT ON etapa_aprs
                FOR EACH ROW
                WHEN NEW.numero_etapa IS NULL
                    OR typeof(NEW.numero_etapa) <> 'integer'
                    OR NEW.numero_etapa <= 0
                BEGIN
                    SELECT RAISE(
                        ABORT,
                        'Numero de etapa invalido'
                    );
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER etapa_aprs_numero_update_check
                BEFORE UPDATE OF numero_etapa ON etapa_aprs
                FOR EACH ROW
                WHEN NEW.numero_etapa IS NULL
                    OR typeof(NEW.numero_etapa) <> 'integer'
                    OR NEW.numero_etapa <= 0
                BEGIN
                    SELECT RAISE(
                        ABORT,
                        'Numero de etapa invalido'
                    );
                END;
            ");

            return;
        }

        throw new \RuntimeException(
            'Banco de dados nao suportado por esta migration.'
        );
    }

    /**
     * Remove as restricoes adicionadas.
     */
    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {

            DB::statement("
                ALTER TABLE etapa_aprs
                DROP CONSTRAINT etapa_aprs_numero_etapa_check
            ");

            return;
        }

        if ($driver === 'sqlite') {

            DB::unprepared("
                DROP TRIGGER IF EXISTS
                etapa_aprs_numero_insert_check
            ");

            DB::unprepared("
                DROP TRIGGER IF EXISTS
                etapa_aprs_numero_update_check
            ");

            return;
        }

        throw new \RuntimeException(
            'Banco de dados nao suportado por esta migration.'
        );
    }
};