<?php

namespace Tests\Feature;

use App\Models\Apr;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RequestFieldProtectionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Retorna dados ficticios de um cliente.
     */
    private function dadosCliente(): array
    {
        return [
            'nome' => 'Cliente de Teste',
            'endereco' => 'Rua de Teste',
            'numero' => '100',
            'bairro' => 'Centro',
            'cidade' => 'Americana',
            'estado' => 'SP',
            'tel_celular' => '19900000000',
            'email' => 'cliente@example.com',
        ];
    }

    /**
     * Cria uma APR com relacionamentos validos.
     */
    private function criarApr(User $usuario): Apr
    {
        $cliente = $usuario->clientes()->create(
            $this->dadosCliente()
        );

        $apr = $usuario->aprs()->create([
            'cliente_id' => $cliente->id,
            'local' => 'Local Original',
            'atividade' => 'Atividade de Teste',
            'responsavel_nome' => 'Responsavel de Teste',
            'responsavel_crea' => null,
            'data_emissao' => '2026-11-30',
        ]);

        $apr->etapas()->create([
            'numero_etapa' => 1,
            'descricao' => 'Etapa Original',
            'riscos_envolvidos' => 'Risco de Teste',
            'medidas_controle' => 'Controle de Teste',
        ]);

        $apr->executantes()->create([
            'nome' => 'Executante Original',
            'funcao' => 'Funcao de Teste',
            'matricula' => null,
        ]);

        return $apr;
    }

    /**
     * Impede a manipulacao dos atributos internos
     * durante a criacao de um cliente.
     */
    public function test_criacao_cliente_ignora_atributos_internos(): void
    {
        $usuario = User::factory()->create();
        $outroUsuario = User::factory()->create();

        Sanctum::actingAs($usuario);

        $dados = array_merge(
            $this->dadosCliente(),
            [
                'id' => 999999,
                'user_id' => $outroUsuario->id,
                'created_at' => '2000-01-01 00:00:00',
                'updated_at' => '2000-01-01 00:00:00',
                'campo_extra' => 'Valor indevido',
            ]
        );

        $resposta = $this->postJson(
            '/api/clientes',
            $dados
        );

        $resposta
            ->assertCreated()
            ->assertJsonPath('user_id', $usuario->id)
            ->assertJsonMissingPath('campo_extra');

        $cliente = $usuario->clientes()
            ->findOrFail($resposta->json('id'));

        $this->assertNotEquals(
            999999,
            $cliente->id
        );

        $this->assertNotSame(
            '2000-01-01 00:00:00',
            $cliente->getRawOriginal('created_at')
        );

        $this->assertNotSame(
            '2000-01-01 00:00:00',
            $cliente->getRawOriginal('updated_at')
        );

        $this->assertDatabaseCount('clientes', 1);

        $this->assertDatabaseMissing('clientes', [
            'user_id' => $outroUsuario->id,
        ]);
    }

    /**
     * Preserva os atributos internos da APR
     * durante uma atualizacao autorizada.
     */
    public function test_atualizacao_apr_ignora_atributos_internos(): void
    {
        $usuario = User::factory()->create();
        $outroUsuario = User::factory()->create();

        $apr = $this->criarApr($usuario);

        $dataCriacao = $apr->getRawOriginal(
            'created_at'
        );

        Sanctum::actingAs($usuario);

        $this->patchJson(
            "/api/aprs/{$apr->id}",
            [
                'versao' => 1,
                'local' => 'Local Atualizado',
                'id' => 999999,
                'user_id' => $outroUsuario->id,
                'created_at' => '2000-01-01 00:00:00',
                'updated_at' => '2000-01-01 00:00:00',
                'campo_extra' => 'Valor indevido',
            ]
        )->assertOk();

        $apr->refresh();

        $this->assertSame(
            $usuario->id,
            $apr->user_id
        );

        $this->assertSame(
            'Local Atualizado',
            $apr->local
        );

        $this->assertSame(
            2,
            $apr->versao
        );

        $this->assertSame(
            $dataCriacao,
            $apr->getRawOriginal('created_at')
        );

        $this->assertNotSame(
            '2000-01-01 00:00:00',
            $apr->getRawOriginal('updated_at')
        );

        $this->assertDatabaseMissing('aprs', [
            'id' => 999999,
        ]);

        $this->assertDatabaseMissing('aprs', [
            'user_id' => $outroUsuario->id,
        ]);

        $this->assertDatabaseCount('aprs', 1);
    }

    /**
     * Rejeita campos internos nos relacionamentos
     * durante a atualizacao de uma APR.
     */
    public function test_atualizacao_rejeita_campos_internos_nos_relacionamentos(): void
    {
        $usuario = User::factory()->create();

        $apr = $this->criarApr($usuario);

        $etapaOriginal = $apr->etapas()->firstOrFail();
        $executanteOriginal = $apr->executantes()->firstOrFail();

        Sanctum::actingAs($usuario);

        $this->patchJson(
            "/api/aprs/{$apr->id}",
            [
                'versao' => 1,
                'local' => 'Local Indevido',

                'etapas' => [
                    [
                        'apr_id' => 999999,
                        'numero_etapa' => 1,
                        'descricao' => 'Nova Etapa',
                        'riscos_envolvidos' => 'Novo Risco',
                        'medidas_controle' => 'Novo Controle',
                    ],
                ],

                'executantes' => [
                    [
                        'apr_id' => 999999,
                        'nome' => 'Novo Executante',
                        'funcao' => 'Nova Funcao',
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'etapas.0',
                'executantes.0',
            ]);

        $this->assertDatabaseHas('aprs', [
            'id' => $apr->id,
            'local' => 'Local Original',
            'versao' => 1,
        ]);

        $this->assertDatabaseHas('etapa_aprs', [
            'id' => $etapaOriginal->id,
            'apr_id' => $apr->id,
            'descricao' => 'Etapa Original',
        ]);

        $this->assertDatabaseHas('executante_a_p_r_s', [
            'id' => $executanteOriginal->id,
            'apr_id' => $apr->id,
            'nome' => 'Executante Original',
        ]);

        $this->assertDatabaseCount('etapa_aprs', 1);

        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            1
        );
    }
}
