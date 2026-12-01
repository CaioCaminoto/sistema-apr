<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiRateLimitingTest extends TestCase
{
    use RefreshDatabase;

    private const LIMITE_CONSULTAS = 120;

    private const LIMITE_GRAVACOES = 30;

    /**
     * TESTE 01
     *
     * Bloqueia consultas excessivas de um usuario.
     */
    public function test_limite_de_consultas_autenticadas(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        for ($i = 0; $i < self::LIMITE_CONSULTAS; $i++) {

            $this->getJson('/api/user')
                ->assertOk();
        }

        $this->getJson('/api/user')
            ->assertStatus(429)
            ->assertHeader('Retry-After');
    }

    /**
     * TESTE 02
     *
     * Bloqueia requisicoes excessivas de gravacao,
     * inclusive quando os dados enviados sao invalidos.
     */
    public function test_limite_de_gravacoes_autenticadas(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        for ($i = 0; $i < self::LIMITE_GRAVACOES; $i++) {

            $this->postJson('/api/clientes', [])
                ->assertUnprocessable();
        }

        $this->postJson('/api/clientes', [])
            ->assertStatus(429)
            ->assertHeader('Retry-After');

        $this->assertDatabaseCount('clientes', 0);
    }

    /**
     * TESTE 03
     *
     * O limite de um usuario nao deve prejudicar
     * outro usuario autenticado.
     */
    public function test_limitadores_sao_individuais(): void
    {
        $primeiroUsuario = User::factory()->create();

        $segundoUsuario = User::factory()->create();

        Sanctum::actingAs($primeiroUsuario);

        for ($i = 0; $i < self::LIMITE_CONSULTAS; $i++) {

            $this->getJson('/api/user')
                ->assertOk();
        }

        $this->getJson('/api/user')
            ->assertStatus(429);

        Sanctum::actingAs($segundoUsuario);

        $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath(
                'id',
                $segundoUsuario->id
            );
    }

    /**
     * TESTE 04
     *
     * Consultas e gravacoes devem possuir
     * limites independentes.
     */
    public function test_consultas_e_gravacoes_possuem_limites_independentes(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        for ($i = 0; $i < self::LIMITE_GRAVACOES; $i++) {

            $this->postJson('/api/clientes', [])
                ->assertUnprocessable();
        }

        $this->postJson('/api/clientes', [])
            ->assertStatus(429);

        $this->getJson('/api/user')
            ->assertOk();

        $this->getJson('/api/clientes')
            ->assertOk();

        $this->getJson('/api/aprs')
            ->assertOk();
    }

    /**
     * TESTE 05
     *
     * Libera novas requisicoes apos
     * o encerramento do periodo de bloqueio.
     */
    public function test_limite_expira_apos_um_minuto(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        for ($i = 0; $i < self::LIMITE_GRAVACOES; $i++) {

            $this->postJson('/api/clientes', [])
                ->assertUnprocessable();
        }

        $this->postJson('/api/clientes', [])
            ->assertStatus(429);

        $this->travel(61)->seconds();

        try {

            $this->postJson('/api/clientes', [])
                ->assertUnprocessable();

        } finally {

            $this->travelBack();
        }
    }

    /**
     * TESTE 06
     *
     * O limite de gravacoes nao deve impedir
     * o encerramento da autenticacao.
     */
    public function test_logout_permanece_disponivel_apos_bloqueio(): void
    {
        $user = User::factory()->create();

        $token = $user->createToken(
            'teste-rate-limiting'
        );

        $this->withToken(
            $token->plainTextToken
        );

        for ($i = 0; $i < self::LIMITE_GRAVACOES; $i++) {

            $this->postJson('/api/clientes', [])
                ->assertUnprocessable();
        }

        $this->postJson('/api/clientes', [])
            ->assertStatus(429);

        $this->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseMissing(
            'personal_access_tokens',
            [
                'id' => $token->accessToken->id,
            ]
        );
    }

    /**
     * TESTE 07
     *
     * O limite de consultas deve ser compartilhado
     * entre as rotas autenticadas.
     */
    public function test_limite_compartilhado_entre_rotas(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        for ($i = 0; $i < 40; $i++) {

            $this->getJson('/api/user')
                ->assertOk();

            $this->getJson('/api/clientes')
                ->assertOk();

            $this->getJson('/api/aprs')
                ->assertOk();
        }

        $this->getJson('/api/catalogo-riscos')
            ->assertStatus(429)
            ->assertHeader('Retry-After');
    }

    /**
     * TESTE 08
     *
     * As respostas de bloqueio tambem devem
     * possuir protecao contra cache.
     */
    public function test_resposta_de_bloqueio_nao_permite_cache(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        for ($i = 0; $i < self::LIMITE_GRAVACOES; $i++) {

            $this->postJson('/api/clientes', [])
                ->assertUnprocessable();
        }

        $response = $this->postJson(
            '/api/clientes',
            []
        )->assertStatus(429);

        $headers = $response->baseResponse->headers;

        $this->assertTrue(
            $headers->hasCacheControlDirective('no-store')
        );

        $this->assertTrue(
            $headers->hasCacheControlDirective('private')
        );
    }
}
