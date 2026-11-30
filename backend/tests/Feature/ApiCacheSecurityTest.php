<?php

namespace Tests\Feature;

use DateTimeImmutable;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ApiCacheSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Confirma que a resposta nao pode ser
     * armazenada em caches HTTP.
     */
    private function assertRespostaSemCache(
        TestResponse $response
    ): void {

        $headers = $response->baseResponse->headers;

        $this->assertTrue(
            $headers->hasCacheControlDirective('no-store'),
            'A resposta deveria possuir a diretiva no-store.'
        );

        $this->assertTrue(
            $headers->hasCacheControlDirective('private'),
            'A resposta deveria possuir a diretiva private.'
        );

        $this->assertFalse(
            $headers->hasCacheControlDirective('public'),
            'A resposta nao deveria permitir cache publico.'
        );
    }

    /**
     * TESTE 01
     *
     * Impede o armazenamento em cache
     * das informacoes do usuario autenticado.
     */
    public function test_perfil_do_usuario_nao_permite_cache(): void
    {
        $user = User::factory()->create();

        $token = $user
            ->createToken('teste-cache')
            ->plainTextToken;

        $response = $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('id', $user->id);

        $this->assertRespostaSemCache($response);
    }

    /**
     * TESTE 02
     *
     * Impede o armazenamento em cache
     * da resposta contendo o token de autenticacao.
     */
    public function test_resposta_de_login_nao_permite_cache(): void
    {
        $senha = 'Senha ficticia para teste de cache 2026!';

        $user = User::factory()->create([
            'password' => Hash::make($senha),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => $senha,
        ])
            ->assertOk()
            ->assertJsonPath(
                'tipo_autenticacao',
                'bearer'
            )
            ->assertJsonStructure([
                'user',
                'token',
                'tipo_autenticacao',
            ]);

        $this->assertRespostaSemCache($response);
    }

    /**
     * TESTE 03
     *
     * Impede o armazenamento em cache
     * das respostas de validacao.
     */
    public function test_erros_de_validacao_nao_permitem_cache(): void
    {
        $response = $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email',
                'password',
            ]);

        $this->assertRespostaSemCache($response);
    }

    /**
     * TESTE 04
     *
     * Preserva a protecao contra cache
     * nas respostas de acesso nao autenticado.
     */
    public function test_resposta_nao_autenticada_nao_permite_cache(): void
    {
        $response = $this->getJson('/api/user')
            ->assertUnauthorized();

        $this->assertRespostaSemCache($response);
    }

        /**
     * Garante que a API remova validadores de cache
     * definidos anteriormente na resposta.
     */
    public function test_api_remove_validadores_de_cache(): void
    {
        Route::get('/api/teste-validadores-cache', function () {

            return response()
                ->json([
                    'mensagem' => 'Resposta de teste.',
                ])
                ->setEtag('versao-teste')
                ->setLastModified(
                    new DateTimeImmutable('2026-01-01T00:00:00Z')
                )
                ->setPublic()
                ->setMaxAge(600);
        });

        $response = $this->getJson(
            '/api/teste-validadores-cache'
        );

        $response
            ->assertOk()
            ->assertHeaderMissing('ETag')
            ->assertHeaderMissing('Last-Modified');

        $this->assertRespostaSemCache($response);

        $this->assertFalse(
            $response->baseResponse->headers
                ->hasCacheControlDirective('max-age')
        );
    }

        /**
     * Impede o armazenamento da resposta
     * utilizada para inicializar a sessao.
     */
    public function test_endpoint_csrf_nao_permite_cache(): void
    {
        $response = $this->getJson(
            '/sanctum/csrf-cookie'
        );

        $response
            ->assertNoContent()
            ->assertCookie(config('session.cookie'))
            ->assertCookie('XSRF-TOKEN')
            ->assertHeaderMissing('ETag')
            ->assertHeaderMissing('Last-Modified');

        $this->assertRespostaSemCache($response);
    }

        /**
     * Garante que a politica de cache da API
     * nao interfira nas demais rotas.
     */
    public function test_preserva_cache_fora_da_api(): void
    {
        Route::get('/teste-cache-web', function () {

            return response(
                'Conteudo publico de teste.'
            )
                ->setEtag('versao-publica')
                ->setLastModified(
                    new DateTimeImmutable('2026-01-01T00:00:00Z')
                )
                ->setPublic()
                ->setMaxAge(600);
        });

        $response = $this->get(
            '/teste-cache-web'
        );

        $response
            ->assertOk()
            ->assertHeader(
                'ETag',
                '"versao-publica"'
            )
            ->assertHeader(
                'Last-Modified',
                'Thu, 01 Jan 2026 00:00:00 GMT'
            );

        $headers = $response->baseResponse->headers;

        $this->assertTrue(
            $headers->hasCacheControlDirective('public')
        );

        $this->assertFalse(
            $headers->hasCacheControlDirective('no-store')
        );

        $this->assertSame(
            '600',
            (string) $headers->getCacheControlDirective(
                'max-age'
            )
        );
    }
}