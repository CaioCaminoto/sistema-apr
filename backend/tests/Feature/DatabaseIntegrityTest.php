<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\CodigoPublicoApr;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseIntegrityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Cria um usuario ficticio.
     */
    private function criarUsuario(): User
    {
        return User::factory()->create();
    }

    /**
     * Cria um cliente ficticio.
     */
    private function criarCliente(User $user): int
    {
        return DB::table('clientes')->insertGetId([
            'user_id' => $user->id,
            'nome' => 'Cliente de Teste',
            'endereco' => 'Rua de Teste',
            'numero' => '100',
            'bairro' => 'Centro',
            'cidade' => 'Americana',
            'estado' => 'SP',
            'tel_celular' => '19900000000',
            'email' => 'cliente@example.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Retorna dados ficticios de uma APR.
     */
    private function dadosApr(
        ?int $userId,
        int $clienteId
    ): array {
        return [
            'user_id' => $userId,
            'codigo_publico' => CodigoPublicoApr::gerar(),
            'cliente_id' => $clienteId,
            'local' => 'Local de Teste',
            'atividade' => 'Atividade de Teste',
            'responsavel_nome' => 'Responsavel de Teste',
            'responsavel_crea' => null,
            'data_emissao' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Cria uma APR ficticia.
     */
    private function criarApr(
        User $user,
        int $clienteId
    ): int {
        return DB::table('aprs')->insertGetId(
            $this->dadosApr($user->id, $clienteId)
        );
    }

    /**
     * Cria uma etapa ficticia.
     */
    private function criarEtapa(
        int $aprId,
        int $numero = 1
    ): int {
        return DB::table('etapa_aprs')->insertGetId([
            'apr_id' => $aprId,
            'numero_etapa' => $numero,
            'descricao' => 'Descricao de Teste',
            'riscos_envolvidos' => 'Texto de Teste',
            'medidas_controle' => 'Texto de Teste',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Cria um executante ficticio.
     */
    private function criarExecutante(int $aprId): int
    {
        return DB::table('executante_a_p_r_s')->insertGetId([
            'apr_id' => $aprId,
            'nome' => 'Executante de Teste',
            'funcao' => 'Funcao de Teste',
            'matricula' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Confirma que o banco rejeita uma operacao invalida.
     */
    private function assertOperacaoRejeitada(
        callable $operacao,
        string $mensagem
    ): void {
        try {
            DB::transaction($operacao);

            $this->fail(
                'O banco deveria rejeitar a operacao.'
            );

        } catch (QueryException $exception) {

            $this->assertStringContainsString(
                $mensagem,
                $exception->errorInfo[2]
                    ?? $exception->getMessage()
            );
        }
    }

    /**
     * Teste 1: indices e chaves estrangeiras ativos.
     */
    public function test_indices_de_integridade_existem(): void
    {
        $this->assertSame(
            'sqlite',
            DB::connection()->getDriverName()
        );

        $this->assertSame(
            ':memory:',
            DB::connection()->getDatabaseName()
        );

        $this->assertSame(
            1,
            (int) DB::selectOne(
                'PRAGMA foreign_keys'
            )->foreign_keys
        );

        $indices = [
            'clientes_user_id_index',
            'clientes_id_user_id_unique',
            'aprs_user_id_id_index',
            'aprs_codigo_publico_unique',
            'aprs_cliente_id_user_id_index',
            'etapa_aprs_apr_id_numero_etapa_unique',
            'executantes_apr_id_index',
            'users_email_normalizado_unique',
        ];

        foreach ($indices as $indice) {

            $this->assertTrue(
                DB::table('sqlite_master')
                    ->where('type', 'index')
                    ->where('name', $indice)
                    ->exists(),
                "Indice nao encontrado: {$indice}"
            );
        }
    }

    /**
     * Teste 2: permite uma APR com propriedade valida.
     */
    public function test_permite_apr_com_proprietario_valido(): void
    {
        $user = $this->criarUsuario();

        $clienteId = $this->criarCliente($user);

        $aprId = $this->criarApr($user, $clienteId);

        $this->assertDatabaseHas('aprs', [
            'id' => $aprId,
            'user_id' => $user->id,
            'cliente_id' => $clienteId,
        ]);
    }

    /**
     * Teste 3: impede APR sem proprietario.
     */
    public function test_rejeita_apr_sem_proprietario(): void
    {
        $user = $this->criarUsuario();

        $clienteId = $this->criarCliente($user);

        $this->assertOperacaoRejeitada(
            fn () => DB::table('aprs')->insert(
                $this->dadosApr(null, $clienteId)
            ),
            'NOT NULL constraint failed: aprs.user_id'
        );

        $this->assertDatabaseCount('aprs', 0);
    }

    /**
     * Teste 4: impede cliente de outro usuario.
     */
    public function test_rejeita_apr_com_cliente_de_outro_usuario(): void
    {
        $user1 = $this->criarUsuario();
        $user2 = $this->criarUsuario();

        $clienteId = $this->criarCliente($user1);

        $this->assertOperacaoRejeitada(
            fn () => DB::table('aprs')->insert(
                $this->dadosApr($user2->id, $clienteId)
            ),
            'FOREIGN KEY constraint failed'
        );

        $this->assertDatabaseCount('aprs', 0);
    }

    /**
     * Teste 5: impede alteracao indevida do cliente.
     */
    public function test_rejeita_atualizacao_para_cliente_incompativel(): void
    {
        $user1 = $this->criarUsuario();
        $user2 = $this->criarUsuario();

        $cliente1 = $this->criarCliente($user1);
        $cliente2 = $this->criarCliente($user2);

        $aprId = $this->criarApr($user1, $cliente1);

        $this->assertOperacaoRejeitada(
            fn () => DB::table('aprs')
                ->where('id', $aprId)
                ->update([
                    'cliente_id' => $cliente2,
                ]),
            'FOREIGN KEY constraint failed'
        );

        $this->assertDatabaseHas('aprs', [
            'id' => $aprId,
            'cliente_id' => $cliente1,
        ]);
    }

    /**
     * Teste 6: impede mudanca incompativel
     * do proprietario de um cliente.
     */
    public function test_rejeita_alteracao_do_proprietario_do_cliente(): void
    {
        $user1 = $this->criarUsuario();
        $user2 = $this->criarUsuario();

        $clienteId = $this->criarCliente($user1);

        $this->criarApr($user1, $clienteId);

        $this->assertOperacaoRejeitada(
            fn () => DB::table('clientes')
                ->where('id', $clienteId)
                ->update([
                    'user_id' => $user2->id,
                ]),
            'FOREIGN KEY constraint failed'
        );

        $this->assertDatabaseHas('clientes', [
            'id' => $clienteId,
            'user_id' => $user1->id,
        ]);
    }

    /**
     * Teste 7: impede etapas duplicadas.
     */
    public function test_rejeita_numero_de_etapa_duplicado(): void
    {
        $user = $this->criarUsuario();

        $clienteId = $this->criarCliente($user);
        $aprId = $this->criarApr($user, $clienteId);

        $this->criarEtapa($aprId, 1);

        $this->assertOperacaoRejeitada(
            fn () => $this->criarEtapa($aprId, 1),
            'UNIQUE constraint failed'
        );

        $this->assertDatabaseCount('etapa_aprs', 1);
    }

    /**
     * Teste 8: permite numeros iguais em APRs diferentes.
     */
    public function test_permite_mesmo_numero_em_aprs_diferentes(): void
    {
        $user = $this->criarUsuario();

        $clienteId = $this->criarCliente($user);

        $apr1 = $this->criarApr($user, $clienteId);
        $apr2 = $this->criarApr($user, $clienteId);

        $this->criarEtapa($apr1, 1);
        $this->criarEtapa($apr2, 1);

        $this->assertDatabaseCount('etapa_aprs', 2);
    }

    /**
     * Teste 9: impede numeros zero e negativos.
     */
    public function test_rejeita_numeracao_invalida(): void
    {
        $user = $this->criarUsuario();

        $clienteId = $this->criarCliente($user);
        $aprId = $this->criarApr($user, $clienteId);

        foreach ([0, -1] as $numero) {

            $this->assertOperacaoRejeitada(
                fn () => $this->criarEtapa(
                    $aprId,
                    $numero
                ),
                'Numero de etapa invalido'
            );
        }

        $this->assertDatabaseCount('etapa_aprs', 0);
    }

    /**
     * Teste 10: protege atualizacoes de numeracao.
     */
    public function test_rejeita_atualizacao_de_numero_invalido(): void
    {
        $user = $this->criarUsuario();

        $clienteId = $this->criarCliente($user);
        $aprId = $this->criarApr($user, $clienteId);

        $etapaId = $this->criarEtapa($aprId, 1);

        $this->assertOperacaoRejeitada(
            fn () => DB::table('etapa_aprs')
                ->where('id', $etapaId)
                ->update([
                    'numero_etapa' => 0,
                ]),
            'Numero de etapa invalido'
        );

        $this->assertDatabaseHas('etapa_aprs', [
            'id' => $etapaId,
            'numero_etapa' => 1,
        ]);
    }

    /**
     * Teste 11: impede cadastro com perfil invalido.
     */
    public function test_rejeita_insercao_de_perfil_invalido(): void
    {
        $this->assertOperacaoRejeitada(
            fn () => DB::table('users')->insert([
                'name' => 'Usuario de Teste',
                'email' => 'usuario@example.com',
                'password' => Hash::make(
                    'SenhaFicticia!2026Abcd'
                ),
                'role' => 'superadmin',
                'created_at' => now(),
                'updated_at' => now(),
            ]),
            'Perfil de usuario invalido'
        );

        $this->assertDatabaseCount('users', 0);
    }

    /**
     * Teste 12: impede atualizacao para perfil invalido.
     */
    public function test_rejeita_atualizacao_de_perfil_invalido(): void
    {
        $user = $this->criarUsuario();

        $this->assertOperacaoRejeitada(
            fn () => DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'role' => 'visitante',
                ]),
            'Perfil de usuario invalido'
        );

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'aluno',
        ]);
    }

    /**
     * Teste 13: protege o historico das APRs.
     */
    public function test_impede_exclusao_de_usuario_com_aprs(): void
    {
        $user = $this->criarUsuario();

        $clienteId = $this->criarCliente($user);
        $aprId = $this->criarApr($user, $clienteId);

        $etapaId = $this->criarEtapa($aprId);
        $executanteId = $this->criarExecutante($aprId);

        $this->assertOperacaoRejeitada(
            fn () => DB::table('users')
                ->where('id', $user->id)
                ->delete(),
            'Usuario possui APRs vinculadas'
        );

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);

        $this->assertDatabaseHas('aprs', [
            'id' => $aprId,
        ]);

        $this->assertDatabaseHas('etapa_aprs', [
            'id' => $etapaId,
        ]);

        $this->assertDatabaseHas('executante_a_p_r_s', [
            'id' => $executanteId,
        ]);
    }

    /**
     * Teste 14: permite exclusao de usuario sem vinculos.
     */
    public function test_permite_exclusao_de_usuario_sem_vinculos(): void
    {
        $user = $this->criarUsuario();

        DB::table('users')
            ->where('id', $user->id)
            ->delete();

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    /**
     * Teste 15: preserva a exclusao em cascata
     * dos dependentes de uma APR.
     */
    public function test_exclusao_de_apr_remove_dependentes(): void
    {
        $user = $this->criarUsuario();

        $clienteId = $this->criarCliente($user);
        $aprId = $this->criarApr($user, $clienteId);

        $etapaId = $this->criarEtapa($aprId);
        $executanteId = $this->criarExecutante($aprId);

        DB::table('aprs')
            ->where('id', $aprId)
            ->delete();

        $this->assertDatabaseMissing('aprs', [
            'id' => $aprId,
        ]);

        $this->assertDatabaseMissing('etapa_aprs', [
            'id' => $etapaId,
        ]);

        $this->assertDatabaseMissing('executante_a_p_r_s', [
            'id' => $executanteId,
        ]);

        $this->assertDatabaseHas('clientes', [
            'id' => $clienteId,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);
    }

    /**
     * Impede que APRs de usuarios distintos compartilhem um codigo.
     */
    public function test_rejeita_codigo_publico_duplicado(): void
    {
        $user1 = $this->criarUsuario();
        $user2 = $this->criarUsuario();
        $cliente1 = $this->criarCliente($user1);
        $cliente2 = $this->criarCliente($user2);

        $dados1 = $this->dadosApr($user1->id, $cliente1);
        $dados2 = $this->dadosApr($user2->id, $cliente2);
        $dados2['codigo_publico'] = $dados1['codigo_publico'];

        DB::table('aprs')->insert($dados1);

        $this->assertOperacaoRejeitada(
            fn () => DB::table('aprs')->insert($dados2),
            'UNIQUE constraint failed: aprs.codigo_publico'
        );

        $this->assertDatabaseCount('aprs', 1);
        $this->assertDatabaseHas('aprs', [
            'user_id' => $user1->id,
            'codigo_publico' => $dados1['codigo_publico'],
        ]);
    }

    /**
     * Impede a insercao de uma APR sem codigo publico.
     */
    public function test_rejeita_insercao_sem_codigo_publico(): void
    {
        $user = $this->criarUsuario();
        $clienteId = $this->criarCliente($user);
        $dados = $this->dadosApr($user->id, $clienteId);

        unset($dados['codigo_publico']);

        $this->assertOperacaoRejeitada(
            fn () => DB::table('aprs')->insert($dados),
            'Codigo publico da APR obrigatorio'
        );

        $this->assertDatabaseCount('aprs', 0);
    }

    /**
     * Impede que um codigo existente seja substituido por nulo.
     */
    public function test_rejeita_atualizacao_do_codigo_publico_para_nulo(): void
    {
        $user = $this->criarUsuario();
        $clienteId = $this->criarCliente($user);
        $aprId = $this->criarApr($user, $clienteId);
        $codigo = DB::table('aprs')->where('id', $aprId)->value('codigo_publico');

        $this->assertOperacaoRejeitada(
            fn () => DB::table('aprs')->where('id', $aprId)->update([
                'codigo_publico' => null,
            ]),
            'Codigo publico da APR obrigatorio'
        );

        $this->assertDatabaseHas('aprs', [
            'id' => $aprId,
            'codigo_publico' => $codigo,
        ]);
    }
}
