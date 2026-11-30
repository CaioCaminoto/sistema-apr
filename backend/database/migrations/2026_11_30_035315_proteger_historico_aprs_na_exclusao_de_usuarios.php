<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Protege o historico das APRs contra
     * exclusoes em cascata de usuarios.
     */
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        // PostgreSQL: substitui CASCADE por RESTRICT.
        if ($driver === 'pgsql') {

            DB::statement("
                ALTER TABLE aprs
                DROP CONSTRAINT aprs_user_id_foreign,
                ADD CONSTRAINT aprs_user_id_foreign
                FOREIGN KEY (user_id)
                REFERENCES users (id)
                ON DELETE RESTRICT
            ");

            return;
        }

        // SQLite: bloqueia a exclusao antes
        // que a operacao em cascata seja executada.
        if ($driver === 'sqlite') {

            DB::unprepared("
                CREATE TRIGGER users_proteger_historico_aprs
                BEFORE DELETE ON users
                FOR EACH ROW
                WHEN EXISTS (
                    SELECT 1
                    FROM aprs
                    WHERE user_id = OLD.id
                )
                BEGIN
                    SELECT RAISE(
                        ABORT,
                        'Usuario possui APRs vinculadas'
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
     * Restaura a regra anterior de exclusao.
     */
    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {

            DB::statement("
                ALTER TABLE aprs
                DROP CONSTRAINT aprs_user_id_foreign,
                ADD CONSTRAINT aprs_user_id_foreign
                FOREIGN KEY (user_id)
                REFERENCES users (id)
                ON DELETE CASCADE
            ");

            return;
        }

        if ($driver === 'sqlite') {

            DB::unprepared("
                DROP TRIGGER IF EXISTS
                users_proteger_historico_aprs
            ");

            return;
        }

        throw new \RuntimeException(
            'Banco de dados nao suportado por esta migration.'
        );
    }
};