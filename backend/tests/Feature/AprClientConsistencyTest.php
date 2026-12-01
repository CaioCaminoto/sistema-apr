<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AprClientConsistencyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Cria um cliente associado ao usuario.
     */
    private function criarCliente(
        User $usuario
    ): Cliente {

        return $usuario->clientes()->create([
            'nome' => 'Cliente de Teste',
            'endereco' => 'Rua Exemplo',
            'numero' => '100',
            'bairro' => 'Centro',
            'cidade' => 'Americana',
            'estado' => 'SP',
            'tel_celular' => '19999999999',
        ]);
    }

    /**
     * Retorna dados validos para criacao de uma APR.
     */
    private function dadosApr(int $clienteId): array
    {
        return [
            'cliente_id' => $clienteId,
            'local' => 'Setor de Teste',
            'atividade' => 'Atividade de Teste',
            'responsavel_nome' => 'Responsavel Teste',
            'responsavel_crea' => null,
            'data_emissao' => '2026-11-30',

            'etapas' => [
                [
                    'numero_etapa' => 1,
                    'descricao' => 'Etapa de Teste',
                    'riscos_envolvidos' => 'Risco de Teste',
                    'medidas_controle' => 'Medida de Teste',
                ],
            ],

            'executantes' => [
                [
                    'nome' => 'Executante Teste',
                    'funcao' => 'Tecnico',
                    'matricula' => null,
                ],
            ],
        ];
    }

    /**
     * Simula a exclusao do cliente imediatamente
     * apos a consulta de validacao.
     *
     * A simulacao ocorre exclusivamente no banco
     * isolado de testes.
     */
    private function removerClienteAposValidacao(
        int $clienteId,
        bool &$removido
    ): void {

        DB::listen(
            function (QueryExecuted $query) use (
                $clienteId,
                &$removido
            ): void {

                // Impede que a simulacao seja repetida.
                if ($removido) {
                    return;
                }

                $sql = strtolower($query->sql);

                // Identifica a consulta utilizada
                // pela regra exists no SQLite.
                if (
                    ! str_contains($sql, 'count(')
                    || ! str_contains($sql, '"clientes"')
                ) {
                    return;
                }

                $removido = true;

                // Simula a exclusao apos a consulta
                // e antes da gravacao da APR.
                DB::table('clientes')
                    ->where('id', $clienteId)
                    ->delete();
            }
        );
    }

    /**
     * Impede erro interno quando o cliente deixa
     * de existir durante a criacao da APR.
     */
    public function test_criacao_trata_cliente_excluido_apos_validacao(): void
    {
        $usuario = User::factory()->create();

        $cliente = $this->criarCliente($usuario);

        Sanctum::actingAs($usuario);

        $removido = false;

        $this->removerClienteAposValidacao(
            $cliente->id,
            $removido
        );

        $response = $this->postJson(
            '/api/aprs',
            $this->dadosApr($cliente->id)
        );

        // Confirma que o cenario foi simulado.
        $this->assertTrue($removido);

        // A API deve retornar um erro de validacao,
        // em vez de um erro interno.
        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cliente_id']);

        $this->assertDatabaseMissing('clientes', [
            'id' => $cliente->id,
        ]);

        // Nenhum registro parcial deve ser criado.
        $this->assertDatabaseCount('aprs', 0);

        $this->assertDatabaseCount('etapa_aprs', 0);

        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            0
        );
    }

    /**
     * Preserva a APR original quando o novo cliente
     * deixa de existir durante uma atualizacao.
     */
    public function test_atualizacao_preserva_apr_quando_novo_cliente_e_excluido(): void
    {
        $usuario = User::factory()->create();

        $clienteOriginal = $this->criarCliente(
            $usuario
        );

        $novoCliente = $this->criarCliente(
            $usuario
        );

        Sanctum::actingAs($usuario);

        // Cria uma APR valida.
        $aprId = $this->postJson(
            '/api/aprs',
            $this->dadosApr($clienteOriginal->id)
        )
            ->assertCreated()
            ->json('id');

        $removido = false;

        $this->removerClienteAposValidacao(
            $novoCliente->id,
            $removido
        );

        // Tenta associar a APR ao novo cliente.
        $response = $this->patchJson(
            "/api/aprs/{$aprId}",
            [
                'versao' => 1,
                'cliente_id' => $novoCliente->id,
                'local' => 'Local Alterado',
            ]
        );

        $this->assertTrue($removido);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['cliente_id']);

        // Preserva o cliente, os dados e a versao originais.
        $this->assertDatabaseHas('aprs', [
            'id' => $aprId,
            'user_id' => $usuario->id,
            'cliente_id' => $clienteOriginal->id,
            'local' => 'Setor de Teste',
            'versao' => 1,
        ]);

        $this->assertDatabaseMissing('clientes', [
            'id' => $novoCliente->id,
        ]);

        $this->assertDatabaseCount('aprs', 1);

        $this->assertDatabaseCount('etapa_aprs', 1);

        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            1
        );
    }
}
