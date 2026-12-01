<?php

use App\Support\CodigoPublicoApr;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Preserva as APRs existentes e atribui codigos publicos permanentes.
     */
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if (! in_array($driver, ['pgsql', 'sqlite'], true)) {
            throw new RuntimeException('Banco de dados nao suportado por esta migration.');
        }

        DB::transaction(function () use ($driver): void {
            Schema::table('aprs', function (Blueprint $table): void {
                $table->string('codigo_publico', 13)->nullable();
                $table->unique('codigo_publico', 'aprs_codigo_publico_unique');
            });

            // Somente o novo campo e modificado nos documentos antigos.
            DB::table('aprs')
                ->select('id')
                ->whereNull('codigo_publico')
                ->chunkById(200, function ($aprs): void {
                    foreach ($aprs as $apr) {
                        DB::table('aprs')
                            ->where('id', $apr->id)
                            ->whereNull('codigo_publico')
                            ->update(['codigo_publico' => $this->gerarCodigoDisponivel()]);
                    }
                });

            if ($driver === 'pgsql') {
                DB::statement('ALTER TABLE aprs ALTER COLUMN codigo_publico SET NOT NULL');

                return;
            }

            // Evita reconstruir a tabela SQLite e suas relacoes existentes.
            // Os triggers impedem valores nulos em novas insercoes e alteracoes.
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER aprs_codigo_publico_insert_check
                BEFORE INSERT ON aprs
                FOR EACH ROW
                WHEN NEW.codigo_publico IS NULL
                BEGIN
                    SELECT RAISE(ABORT, 'Codigo publico da APR obrigatorio');
                END;
                SQL);

            DB::unprepared(<<<'SQL'
                CREATE TRIGGER aprs_codigo_publico_update_check
                BEFORE UPDATE OF codigo_publico ON aprs
                FOR EACH ROW
                WHEN NEW.codigo_publico IS NULL
                BEGIN
                    SELECT RAISE(ABORT, 'Codigo publico da APR obrigatorio');
                END;
                SQL);
        });
    }

    private function gerarCodigoDisponivel(): string
    {
        for ($tentativa = 1; $tentativa <= 20; $tentativa++) {
            $codigo = CodigoPublicoApr::gerar();

            if (! DB::table('aprs')->where('codigo_publico', $codigo)->exists()) {
                return $codigo;
            }
        }

        throw new RuntimeException('Nao foi possivel atribuir um codigo publico exclusivo.');
    }

    /**
     * Remove a coluna e os codigos atribuidos, sem excluir documentos.
     */
    public function down(): void
    {
        DB::transaction(function (): void {
            if (DB::connection()->getDriverName() === 'sqlite') {
                DB::unprepared('DROP TRIGGER IF EXISTS aprs_codigo_publico_insert_check');
                DB::unprepared('DROP TRIGGER IF EXISTS aprs_codigo_publico_update_check');
            }

            Schema::table('aprs', function (Blueprint $table): void {
                $table->dropUnique('aprs_codigo_publico_unique');
            });

            DB::statement('ALTER TABLE aprs DROP COLUMN codigo_publico');
        });
    }
};
