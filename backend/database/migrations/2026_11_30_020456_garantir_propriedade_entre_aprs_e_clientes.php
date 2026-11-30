<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Garante que a APR e o cliente
     * pertencam ao mesmo usuario.
     */
    public function up(): void
    {
        // Verificacao preventiva dos registros existentes.
        $inconsistencias = DB::table('aprs as a')
            ->leftJoin('clientes as c', 'c.id', '=', 'a.cliente_id')
            ->where(function ($query) {
                $query->whereNull('a.user_id')
                    ->orWhereNull('c.id')
                    ->orWhereColumn('a.user_id', '!=', 'c.user_id');
            })
            ->exists();

        if ($inconsistencias) {
            throw new \RuntimeException(
                'Existem APRs com clientes ou proprietarios '
                . 'incompativeis. A migration foi interrompida.'
            );
        }

        Schema::table('aprs', function (Blueprint $table) {
            $table->foreign(
                ['cliente_id', 'user_id'],
                'aprs_cliente_id_user_id_foreign'
            )
                ->references(['id', 'user_id'])
                ->on('clientes')
                ->restrictOnDelete()
                ->restrictOnUpdate();
        });
    }

    /**
     * Remove exclusivamente a nova restricao.
     */
    public function down(): void
    {
        Schema::table('aprs', function (Blueprint $table) {
            $table->dropForeign(['cliente_id', 'user_id']);
        });
    }
};