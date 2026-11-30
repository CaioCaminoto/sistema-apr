<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use PDOException;
use Tests\TestCase;

class PostgreSqlCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    private const MENSAGEM_CONFLITO =
        'Nao e possivel excluir este cliente, pois ele esta vinculado a uma ou mais APRs.';

    private const DETALHE_INTERNO =
        'INFORMACAO_INTERNA_FICTICIA_DO_BANCO';

    /**
     * Cria um usuario e um cliente ficticio.
     */
    private function criarCliente(): Cliente
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user, ['*']);

        $clienteId = DB::table('clientes')->insertGetId([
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

        return Cliente::query()->findOrFail($clienteId);
    }

    /**
     * Cria uma excecao ficticia de banco de dados.
     */
    private function criarExcecao(
        string $sqlState,
        int $codigo,
        string $mensagem,
        string $conexao = 'pgsql'
    ): QueryException {

        $pdoException = new PDOException($mensagem);

        $pdoException->errorInfo = [
            $sqlState,
            $codigo,
            $mensagem,
        ];

        return new QueryException(
            $conexao,
            'DELETE FROM clientes WHERE id = ?',
            [1],
            $pdoException
        );
    }

    /**
     * Simula uma falha durante a exclusao,
     * depois da verificacao inicial do controller.
     */
    private function simularFalhaNaExclusao(
        Cliente $cliente,
        QueryException $exception
    ): TestResponse {

        $dispatcherOriginal = Cliente::getEventDispatcher();

        $this->assertNotNull($dispatcherOriginal);

        // Isola o evento criado exclusivamente para este teste.
        Cliente::setEventDispatcher(
            clone $dispatcherOriginal
        );

        $falhaSimulada = false;

        try {

            Cliente::deleting(
                function (Cliente $registro) use (
                    $cliente,
                    $exception,
                    &$falhaSimulada
                ) {

                    if ($registro->id === $cliente->id) {

                        $falhaSimulada = true;

                        throw $exception;
                    }
                }
            );

            $response = $this->deleteJson(
                '/api/clientes/' . $cliente->id
            );

        } finally {

            // Restaura os eventos originais do Eloquent.
            Cliente::setEventDispatcher(
                $dispatcherOriginal
            );
        }

        $this->assertTrue(
            $falhaSimulada,
            'A excecao simulada nao foi executada.'
        );

        // Confirma que o cliente permanece no banco.
        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->id,
            'user_id' => $cliente->user_id,
        ]);

        return $response;
    }

    /**
     * Confirma a resposta segura de conflito.
     */
    private function assertRespostaConflito(
        TestResponse $response
    ): void {

        $response
            ->assertStatus(409)
            ->assertJsonPath(
                'message',
                self::MENSAGEM_CONFLITO
            )
            ->assertJsonPath(
                'mensagem',
                self::MENSAGEM_CONFLITO
            )
            ->assertDontSee(self::DETALHE_INTERNO)
            ->assertDontSee('DELETE FROM clientes');
    }

    /**
     * Teste 1: compatibilidade com PostgreSQL 18.
     */
    public function test_postgresql_18_restrict_retorna_409(): void
    {
        $cliente = $this->criarCliente();

        $exception = $this->criarExcecao(
            '23001',
            7,
            'restrict violation: ' . self::DETALHE_INTERNO
        );

        $response = $this->simularFalhaNaExclusao(
            $cliente,
            $exception
        );

        $this->assertRespostaConflito($response);
    }

    /**
     * Teste 2: preserva compatibilidade com 23503.
     */
    public function test_postgresql_foreign_key_retorna_409(): void
    {
        $cliente = $this->criarCliente();

        $exception = $this->criarExcecao(
            '23503',
            7,
            'foreign key violation: ' . self::DETALHE_INTERNO
        );

        $response = $this->simularFalhaNaExclusao(
            $cliente,
            $exception
        );

        $this->assertRespostaConflito($response);
    }

    /**
     * Teste 3: preserva compatibilidade com SQLite.
     */
    public function test_sqlite_foreign_key_retorna_409(): void
    {
        $cliente = $this->criarCliente();

        $exception = $this->criarExcecao(
            '23000',
            19,
            'FOREIGN KEY constraint failed: '
                . self::DETALHE_INTERNO,
            'sqlite'
        );

        $response = $this->simularFalhaNaExclusao(
            $cliente,
            $exception
        );

        $this->assertRespostaConflito($response);
    }

    /**
     * Teste 4: nao confunde unicidade com chave estrangeira.
     */
    public function test_sqlite_unique_nao_retorna_409(): void
    {
        config(['app.debug' => true]);

        $cliente = $this->criarCliente();

        $exception = $this->criarExcecao(
            '23000',
            19,
            'UNIQUE constraint failed: '
                . self::DETALHE_INTERNO,
            'sqlite'
        );

        $response = $this->simularFalhaNaExclusao(
            $cliente,
            $exception
        );

        $response
            ->assertStatus(500)
            ->assertDontSee(self::DETALHE_INTERNO)
            ->assertDontSee('DELETE FROM clientes');
    }

    /**
     * Teste 5: nao trata unicidade do PostgreSQL
     * como conflito de exclusao de cliente.
     */
    public function test_postgresql_unique_nao_retorna_409(): void
    {
        config(['app.debug' => true]);

        $cliente = $this->criarCliente();

        $exception = $this->criarExcecao(
            '23505',
            7,
            'unique violation: ' . self::DETALHE_INTERNO
        );

        $response = $this->simularFalhaNaExclusao(
            $cliente,
            $exception
        );

        $response
            ->assertStatus(500)
            ->assertDontSee(self::DETALHE_INTERNO)
            ->assertDontSee('DELETE FROM clientes');
    }

    /**
     * Teste 6: erros inesperados permanecem protegidos.
     */
    public function test_erro_inesperado_nao_expoe_dados_internos(): void
    {
        config(['app.debug' => true]);

        $cliente = $this->criarCliente();

        $exception = $this->criarExcecao(
            '42P01',
            7,
            'undefined table: ' . self::DETALHE_INTERNO
        );

        $response = $this->simularFalhaNaExclusao(
            $cliente,
            $exception
        );

        $response
            ->assertStatus(500)
            ->assertDontSee(self::DETALHE_INTERNO)
            ->assertDontSee('DELETE FROM clientes')
            ->assertDontSee('undefined table')
            ->assertDontSee('QueryException');
    }
}