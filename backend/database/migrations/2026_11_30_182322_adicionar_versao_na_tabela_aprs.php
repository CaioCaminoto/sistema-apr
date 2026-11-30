<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adiciona o controle de versao das APRs.
     */
    public function up(): void
    {
        Schema::table('aprs', function (Blueprint $table) {

            // APRs novas e existentes iniciam na versao 1.
            $table->unsignedInteger('versao')
                ->default(1);
        });
    }

    /**
     * Remove exclusivamente a coluna de versionamento.
     */
    public function down(): void
    {
        Schema::table('aprs', function (Blueprint $table) {

            $table->dropColumn('versao');
        });
    }
};