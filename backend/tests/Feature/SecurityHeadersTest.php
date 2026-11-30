<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Testing\TestResponse;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica os cabecalhos de seguranca esperados.
     */
    private function verificarCabecalhos(
        TestResponse $response
    ): void {
        $response->assertHeader(
            'X-Content-Type-Options',
            'nosniff'
        );

        $response->assertHeader(
            'X-Frame-Options',
            'DENY'
        );

        $response->assertHeader(
            'Referrer-Policy',
            'no-referrer'
        );

        $response->assertHeader(
            'Content-Security-Policy',
            "default-src 'none'; frame-ancestors 'none'; "
                . "base-uri 'none'; form-action 'none'"
        );
    }

    /**
     * Protege respostas autenticadas.
     */
    public function test_perfil_possui_cabecalhos_de_seguranca(): void
    {
        $usuario = User::factory()->create();

        Sanctum::actingAs($usuario);

        $response = $this->getJson('/api/user');

        $response->assertOk();

        $this->verificarCabecalhos($response);
    }

    /**
     * Protege respostas de usuarios nao autenticados.
     */
    public function test_resposta_401_possui_cabecalhos(): void
    {
        $response = $this->getJson('/api/user');

        $response->assertUnauthorized();

        $this->verificarCabecalhos($response);
    }

    /**
     * Protege respostas de erros de validacao.
     */
    public function test_resposta_422_possui_cabecalhos(): void
    {
        $response = $this->postJson(
            '/api/login',
            []
        );

        $response->assertUnprocessable();

        $this->verificarCabecalhos($response);
    }

    /**
     * Protege respostas de tamanho excedido.
     */
    public function test_resposta_413_possui_cabecalhos(): void
    {
        $response = $this->postJson(
            '/api/login',
            [
                'email' => str_repeat('a', 16 * 1024),
            ]
        );

        $response->assertStatus(413);

        $this->verificarCabecalhos($response);
    }

    /**
     * Preserva a compatibilidade com o CORS.
     */
    public function test_preflight_possui_cabecalhos(): void
    {
        $origem = 'http://127.0.0.1:5500';

        config([
            'cors.allowed_origins' => [$origem],
        ]);

        $response = $this->optionsJson(
            '/api/login',
            [],
            [
                'Origin' => $origem,

                'Access-Control-Request-Method' =>
                    'POST',

                'Access-Control-Request-Headers' =>
                    'content-type',
            ]
        );

        $response
            ->assertNoContent()
            ->assertHeader(
                'Access-Control-Allow-Origin',
                $origem
            );

        $this->verificarCabecalhos($response);
    }

    /**
     * Protege o endpoint CSRF do Sanctum.
     */
    public function test_endpoint_csrf_possui_cabecalhos(): void
    {
        $response = $this->getJson(
            '/sanctum/csrf-cookie'
        );

        $response->assertNoContent();

        $this->verificarCabecalhos($response);
    }

    /**
     * Nao aplica a CSP restritiva da API
     * indiscriminadamente as paginas HTML.
     */
    public function test_preserva_paginas_html(): void
    {
        Route::get('/teste-cabecalhos-web', function () {
            return response(
                '<html><body>Pagina de teste</body></html>',
                200,
                [
                    'Content-Type' => 'text/html',
                ]
            );
        });

        $response = $this->get(
            '/teste-cabecalhos-web'
        );

        $response
            ->assertOk()
            ->assertHeaderMissing(
                'Content-Security-Policy'
            );
    }
}