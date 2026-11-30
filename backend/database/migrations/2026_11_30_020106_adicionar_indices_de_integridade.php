<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adiciona indices de integridade e desempenho.
     */
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {

            // Consultas de clientes por proprietario.
            $table->index(
                'user_id',
                'clientes_user_id_index'
            );

            // Prepara a futura chave estrangeira composta.
            $table->unique(
                ['id', 'user_id'],
                'clientes_id_user_id_unique'
            );
        });

        Schema::table('aprs', function (Blueprint $table) {

            // Consultas e historico de APRs por usuario.
            $table->index(
                ['user_id', 'id'],
                'aprs_user_id_id_index'
            );

            // Consultas por cliente e proprietario.
            $table->index(
                ['cliente_id', 'user_id'],
                'aprs_cliente_id_user_id_index'
            );
        });

        Schema::table('etapa_aprs', function (Blueprint $table) {

            // Impede numeros de etapas duplicados
            // dentro de uma mesma APR.
            $table->unique(
                ['apr_id', 'numero_etapa'],
                'etapa_aprs_apr_id_numero_etapa_unique'
            );
        });

        Schema::table('executante_a_p_r_s', function (Blueprint $table) {

            // Facilita a consulta dos executantes
            // vinculados a uma APR.
            $table->index(
                'apr_id',
                'executantes_apr_id_index'
            );
        });
    }

    /**
     * Remove exclusivamente os indices
     * adicionados por esta migration.
     */
    public function down(): void
    {
        Schema::table('executante_a_p_r_s', function (Blueprint $table) {

            $table->dropIndex(
                'executantes_apr_id_index'
            );
        });

        Schema::table('etapa_aprs', function (Blueprint $table) {

            $table->dropUnique(
                'etapa_aprs_apr_id_numero_etapa_unique'
            );
        });

        Schema::table('aprs', function (Blueprint $table) {

            $table->dropIndex(
                'aprs_cliente_id_user_id_index'
            );

            $table->dropIndex(
                'aprs_user_id_id_index'
            );
        });

        Schema::table('clientes', function (Blueprint $table) {

            $table->dropUnique(
                'clientes_id_user_id_unique'
            );

            $table->dropIndex(
                'clientes_user_id_index'
            );
        });
    }
};