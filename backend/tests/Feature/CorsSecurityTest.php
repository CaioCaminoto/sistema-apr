<?php

namespace Tests\Feature;

use Tests\TestCase;

class CorsSecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'cors.allowed_origins' => [
                'http://127.0.0.1:5500',
                'http://localhost:5500',
            ],
        ]);
    }

    public function test_permite_origem_local_127(): void
    {
        $response = $this->optionsJson('/api/login', [], [
            'Origin' => 'http://127.0.0.1:5500',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'content-type',
        ]);

        $response->assertNoContent();

        $response->assertHeader(
            'Access-Control-Allow-Origin',
            'http://127.0.0.1:5500'
        );

        $response->assertHeader(
            'Access-Control-Allow-Credentials',
            'true'
        );
    }

    public function test_permite_origem_localhost(): void
    {
        $response = $this->optionsJson('/api/login', [], [
            'Origin' => 'http://localhost:5500',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'content-type',
        ]);

        $response->assertNoContent();

        $response->assertHeader(
            'Access-Control-Allow-Origin',
            'http://localhost:5500'
        );
    }

    public function test_nao_autoriza_origem_desconhecida(): void
    {
        $response = $this->optionsJson('/api/login', [], [
            'Origin' => 'https://externo.example',
            'Access-Control-Request-Method' => 'POST',
        ]);

        $response->assertHeaderMissing(
            'Access-Control-Allow-Origin'
        );
    }

    public function test_nao_autoriza_porta_diferente(): void
    {
        $response = $this->optionsJson('/api/login', [], [
            'Origin' => 'http://127.0.0.1:9999',
            'Access-Control-Request-Method' => 'POST',
        ]);

        $response->assertHeaderMissing(
            'Access-Control-Allow-Origin'
        );
    }

    public function test_nao_autoriza_origem_nula(): void
    {
        $response = $this->optionsJson('/api/login', [], [
            'Origin' => 'null',
            'Access-Control-Request-Method' => 'POST',
        ]);

        $response->assertHeaderMissing(
            'Access-Control-Allow-Origin'
        );
    }

    public function test_permite_preflight_do_sanctum(): void
    {
        $response = $this->optionsJson(
            '/sanctum/csrf-cookie',
            [],
            [
                'Origin' => 'http://127.0.0.1:5500',
                'Access-Control-Request-Method' => 'GET',
                'Access-Control-Request-Headers' => 'x-requested-with',
            ]
        );

        $response->assertNoContent();

        $response->assertHeader(
            'Access-Control-Allow-Origin',
            'http://127.0.0.1:5500'
        );

        $response->assertHeader(
            'Access-Control-Allow-Credentials',
            'true'
        );
    }

    public function test_nao_autoriza_origens_com_lista_vazia(): void
    {
        config([
            'cors.allowed_origins' => [],
        ]);

        $response = $this->optionsJson('/api/login', [], [
            'Origin' => 'http://127.0.0.1:5500',
            'Access-Control-Request-Method' => 'POST',
        ]);

        $response->assertHeaderMissing(
            'Access-Control-Allow-Origin'
        );
    }

    public function test_configuracao_nao_permite_padroes_de_origem(): void
    {
        $this->assertSame(
            [],
            config('cors.allowed_origins_patterns')
        );
    }

        /**
     * Garante a compatibilidade do CORS com
     * atualizacoes autenticadas da API.
     */
    public function test_permite_metodos_e_cabecalhos_autorizados(): void
    {
        $response = $this->optionsJson(
            '/api/aprs/1',
            [],
            [
                'Origin' => 'http://127.0.0.1:5500',

                'Access-Control-Request-Method' =>
                    'PATCH',

                'Access-Control-Request-Headers' =>
                    'content-type, x-xsrf-token, authorization',
            ]
        );

        $response
            ->assertNoContent()
            ->assertHeader(
                'Access-Control-Allow-Origin',
                'http://127.0.0.1:5500'
            )
            ->assertHeader(
                'Access-Control-Allow-Credentials',
                'true'
            );

        $metodos = array_map(
            'trim',
            explode(
                ',',
                (string) $response->baseResponse
                    ->headers
                    ->get('Access-Control-Allow-Methods')
            )
        );

        $cabecalhos = array_map(
            'trim',
            explode(
                ',',
                strtolower(
                    (string) $response->baseResponse
                        ->headers
                        ->get('Access-Control-Allow-Headers')
                )
            )
        );

        $this->assertContains('PATCH', $metodos);

        $this->assertContains(
            'content-type',
            $cabecalhos
        );

        $this->assertContains(
            'x-xsrf-token',
            $cabecalhos
        );

        $this->assertContains(
            'authorization',
            $cabecalhos
        );

        $this->assertNotContains('*', $metodos);
        $this->assertNotContains('*', $cabecalhos);
    }

        /**
     * Impede que o CORS autorize metodos
     * ausentes da configuracao.
     */
    public function test_nao_autoriza_metodo_desconhecido(): void
    {
        $response = $this->optionsJson(
            '/api/aprs',
            [],
            [
                'Origin' => 'http://127.0.0.1:5500',

                'Access-Control-Request-Method' =>
                    'TRACE',
            ]
        );

        $metodos = array_map(
            'trim',
            explode(
                ',',
                strtoupper(
                    (string) $response->baseResponse
                        ->headers
                        ->get('Access-Control-Allow-Methods')
                )
            )
        );

        $this->assertNotContains(
            'TRACE',
            $metodos
        );

        $this->assertNotContains(
            '*',
            $metodos
        );
    }

        /**
     * Impede que o CORS autorize cabecalhos
     * ausentes da configuracao.
     */
    public function test_nao_autoriza_cabecalho_desconhecido(): void
    {
        $response = $this->optionsJson(
            '/api/login',
            [],
            [
                'Origin' => 'http://127.0.0.1:5500',

                'Access-Control-Request-Method' =>
                    'POST',

                'Access-Control-Request-Headers' =>
                    'x-teste-interno',
            ]
        );

        $cabecalhos = array_map(
            'trim',
            explode(
                ',',
                strtolower(
                    (string) $response->baseResponse
                        ->headers
                        ->get('Access-Control-Allow-Headers')
                )
            )
        );

        $this->assertNotContains(
            'x-teste-interno',
            $cabecalhos
        );

        $this->assertNotContains(
            '*',
            $cabecalhos
        );
    }

        /**
     * Garante que requisicoes comuns tambem
     * respeitem as origens autorizadas.
     */
    public function test_resposta_comum_nao_autoriza_origem_desconhecida(): void
    {
        $response = $this->getJson(
            '/api/user',
            [
                'Origin' => 'https://externo.example',
            ]
        );

        $response
            ->assertUnauthorized()
            ->assertHeaderMissing(
                'Access-Control-Allow-Origin'
            );
    }
}