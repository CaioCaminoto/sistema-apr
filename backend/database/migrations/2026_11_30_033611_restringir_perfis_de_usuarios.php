<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Restringe os perfis permitidos no banco.
     */
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        // Verifica os registros existentes.
        $perfisInvalidos = DB::table('users')
            ->where(function ($query) {
                $query->whereNull('role')
                    ->orWhereNotIn('role', ['aluno', 'admin']);
            })
            ->exists();

        if ($perfisInvalidos) {
            throw new \RuntimeException(
                'Existem usuarios com perfis invalidos. '
                . 'A migration foi interrompida.'
            );
        }

        // PostgreSQL: restricao nativa CHECK.
        if ($driver === 'pgsql') {

            DB::statement("
                ALTER TABLE users
                ADD CONSTRAINT users_role_check
                CHECK (role IN ('aluno', 'admin'))
            ");

            return;
        }

        // SQLite: validacao equivalente por triggers.
        if ($driver === 'sqlite') {

            DB::unprepared("
                CREATE TRIGGER users_role_insert_check
                BEFORE INSERT ON users
                FOR EACH ROW
                WHEN NEW.role IS NULL
                    OR NEW.role NOT IN ('aluno', 'admin')
                BEGIN
                    SELECT RAISE(
                        ABORT,
                        'Perfil de usuario invalido'
                    );
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER users_role_update_check
                BEFORE UPDATE OF role ON users
                FOR EACH ROW
                WHEN NEW.role IS NULL
                    OR NEW.role NOT IN ('aluno', 'admin')
                BEGIN
                    SELECT RAISE(
                        ABORT,
                        'Perfil de usuario invalido'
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
                ALTER TABLE users
                DROP CONSTRAINT users_role_check
            ");

            return;
        }

        if ($driver === 'sqlite') {

            DB::unprepared("
                DROP TRIGGER IF EXISTS users_role_insert_check
            ");

            DB::unprepared("
                DROP TRIGGER IF EXISTS users_role_update_check
            ");

            return;
        }

        throw new \RuntimeException(
            'Banco de dados nao suportado por esta migration.'
        );
    }
};