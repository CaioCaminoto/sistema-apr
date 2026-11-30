<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Torna obrigatoria a propriedade das APRs.
     */
    public function up(): void
    {
        // Impede a alteracao caso existam APRs
        // sem um proprietario definido.
        if (DB::table('aprs')->whereNull('user_id')->exists()) {
            throw new \RuntimeException(
                'Existem APRs sem proprietario. '
                . 'Corrija os registros antes de executar a migration.'
            );
        }

        Schema::table('aprs', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')
                ->nullable(false)
                ->change();
        });
    }

    /**
     * Restaura a configuracao anterior.
     */
    public function down(): void
    {
        Schema::table('aprs', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')
                ->nullable()
                ->change();
        });
    }
};