<?php

namespace Tests\Feature;

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ApiRequestSizeSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Limites de tamanho das requisicoes.
     */
    private const LIMITE_AUTH = 16 * 1024;

    private const LIMITE_API = 8 * 1024 * 1024;

    /**
     * Define os cenarios de tamanho das requisicoes
     * de autenticacao.
     */
    public static function tamanhosRequisicao(): iterable
    {
        $rotas = [
            'login' => '/api/login',
            'cadastro' => '/api/register',
        ];

        foreach ($rotas as $nome => $rota) {

            yield "{$nome} abaixo do limite" => [
                $rota,
                self::LIMITE_AUTH - 1,
                422,
            ];

            yield "{$nome} exatamente no limite" => [
                $rota,
                self::LIMITE_AUTH,
                422,
            ];

            yield "{$nome} acima do limite" => [
                $rota,
                self::LIMITE_AUTH + 1,
                413,
            ];
        }
    }

    /**
     * Verifica o limite das requisicoes
     * de login e cadastro.
     */
    #[DataProvider('tamanhosRequisicao')]
    public function test_controla_tamanho_da_requisicao(
        string $rota,
        int $tamanho,
        int $statusEsperado
    ): void {
        $conteudo = '{}' . str_repeat(
            ' ',
            $tamanho - 2
        );

        $this->assertSame(
            $tamanho,
            strlen($conteudo)
        );

        $resposta = $this->call(
            'POST',
            $rota,
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
            ],
            $conteudo
        );

        $resposta->assertStatus($statusEsperado);

        if ($statusEsperado === 413) {

            $resposta->assertExactJson([
                'message' =>
                    'O tamanho da requisicao excede o limite permitido.',
            ]);

            $resposta->assertJsonMissingPath('token');

        } else {

            $resposta->assertJsonValidationErrors([
                'email',
                'password',
            ]);
        }

        $this->assertDatabaseCount('users', 0);

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    /**
     * Define os cenarios do limite geral da API.
     */
    public static function tamanhosApi(): iterable
    {
        yield 'abaixo do limite' => [
            self::LIMITE_API - 1,
            401,
        ];

        yield 'exatamente no limite' => [
            self::LIMITE_API,
            401,
        ];

        yield 'acima do limite' => [
            self::LIMITE_API + 1,
            413,
        ];
    }

    /**
     * Verifica o limite geral antes da autenticacao.
     */
    #[DataProvider('tamanhosApi')]
    public function test_controla_limite_geral_da_api(
        int $tamanho,
        int $statusEsperado
    ): void {
        $conteudo = '{}' . str_repeat(
            ' ',
            $tamanho - 2
        );

        $this->assertSame(
            $tamanho,
            strlen($conteudo)
        );

        $resposta = $this->call(
            'POST',
            '/api/aprs',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
            ],
            $conteudo
        );

        $resposta->assertStatus($statusEsperado);

        if ($statusEsperado === 413) {

            $resposta->assertExactJson([
                'message' =>
                    'O tamanho da requisicao excede o limite permitido.',
            ]);
        }

        $this->assertDatabaseCount('aprs', 0);
    }

    /**
     * Rejeita requisicoes cujo tamanho declarado
     * ultrapassa o limite permitido.
     */
    public function test_rejeita_tamanho_declarado_excessivo(): void
    {
        $resposta = $this->call(
            'POST',
            '/api/login',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'CONTENT_LENGTH' => (string) (
                    self::LIMITE_AUTH + 1
                ),
            ],
            '{}'
        );

        $resposta
            ->assertStatus(413)
            ->assertExactJson([
                'message' =>
                    'O tamanho da requisicao excede o limite permitido.',
            ]);

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    /**
     * Preserva os cabecalhos de seguranca
     * nas respostas de tamanho excedido.
     */
    public function test_resposta_413_preserva_cors_e_cache(): void
    {
        $origem = 'https://frontend.example.test';

        config([
            'cors.allowed_origins' => [$origem],
        ]);

        $conteudo = '{}' . str_repeat(
            ' ',
            self::LIMITE_AUTH - 1
        );

        $resposta = $this->call(
            'POST',
            '/api/login',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_ORIGIN' => $origem,
            ],
            $conteudo
        );

        $resposta
            ->assertStatus(413)
            ->assertHeader(
                'Access-Control-Allow-Origin',
                $origem
            );

        $this->assertTrue(
            $resposta->baseResponse
                ->headers
                ->hasCacheControlDirective('no-store')
        );

        $this->assertTrue(
            $resposta->baseResponse
                ->headers
                ->hasCacheControlDirective('private')
        );

        $resposta->assertHeaderMissing('ETag');

        $resposta->assertHeaderMissing('Last-Modified');
    }

        /**
     * Garante que uma APR com todos os campos
     * em seus limites maximos seja aceita.
     */
    public function test_aceita_apr_com_tamanho_maximo(): void
    {
        $usuario = User::factory()->create();

        $cliente = $usuario->clientes()->create([
            'nome' => 'Cliente de Teste',
            'endereco' => 'Rua de Teste',
            'numero' => '100',
            'bairro' => 'Centro',
            'cidade' => 'Americana',
            'estado' => 'SP',
            'tel_celular' => '19900000000',
            'email' => 'cliente@example.com',
        ]);

        Sanctum::actingAs($usuario);

        // Caractere Unicode de quatro bytes.
        $caractere = "\u{1F600}";

        $texto255 = str_repeat($caractere, 255);
        $texto50 = str_repeat($caractere, 50);
        $texto3000 = str_repeat($caractere, 3000);
        $texto5000 = str_repeat($caractere, 5000);

        $etapas = [];
        $executantes = [];

        // Preenche as 50 etapas permitidas.
        for ($i = 1; $i <= 50; $i++) {

            $etapas[] = [
                'numero_etapa' => $i,
                'descricao' => $texto3000,
                'riscos_envolvidos' => $texto3000,
                'medidas_controle' => $texto5000,
            ];
        }

        // Preenche os 50 executantes permitidos.
        for ($i = 1; $i <= 50; $i++) {

            $executantes[] = [
                'nome' => $texto255,
                'funcao' => $texto255,
                'matricula' => $texto50,
            ];
        }

        $dados = [
            'cliente_id' => $cliente->id,
            'local' => $texto255,
            'atividade' => $texto255,
            'responsavel_nome' => $texto255,
            'responsavel_crea' => $texto50,
            'data_emissao' => '2026-11-30',
            'etapas' => $etapas,
            'executantes' => $executantes,
        ];

        // Mantem os caracteres Unicode escapados
        // para testar um JSON mais extenso.
        $conteudo = json_encode(
            $dados,
            JSON_THROW_ON_ERROR
        );

        $tamanho = strlen($conteudo);

        // Uma APR extensa deve ultrapassar
        // o limite especifico da autenticacao.
        $this->assertGreaterThan(
            self::LIMITE_AUTH,
            $tamanho
        );

        // Mas deve permanecer dentro
        // do limite geral da API.
        $this->assertLessThanOrEqual(
            self::LIMITE_API,
            $tamanho
        );

        $resposta = $this->call(
            'POST',
            '/api/aprs',
            [],
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
            ],
            $conteudo
        );

        $resposta
            ->assertCreated()
            ->assertJsonPath('user_id', $usuario->id)
            ->assertJsonPath('versao', 1);

        // Verifica a integridade dos registros.
        $this->assertDatabaseCount('aprs', 1);
        $this->assertDatabaseCount('etapa_aprs', 50);

        $this->assertDatabaseCount(
            'executante_a_p_r_s',
            50
        );

        $apr = $usuario->aprs()
            ->findOrFail($resposta->json('id'));

        // Verifica se os textos foram preservados.
        $this->assertSame(
            $texto255,
            $apr->local
        );

        $this->assertSame(
            $texto3000,
            $apr->etapas()
                ->where('numero_etapa', 50)
                ->value('descricao')
        );

        $this->assertSame(
            $texto5000,
            $apr->etapas()
                ->where('numero_etapa', 50)
                ->value('medidas_controle')
        );

        $this->assertSame(
            $texto255,
            $apr->executantes()
                ->firstOrFail()
                ->nome
        );
    }
}