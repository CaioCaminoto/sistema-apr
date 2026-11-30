<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Contracts\Encryption\Encrypter;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Session\SessionManager;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CsrfProtectionTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA = 'Frase segura de teste 2026!';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'session.driver' => 'database',
            'session.connection' => 'sqlite',
            'session.encrypt' => true,
            'session.lifetime' => 120,
            'session.secure' => false,
            'session.http_only' => true,
            'session.same_site' => 'lax',
            'sanctum.stateful' => ['127.0.0.1:5500'],
        ]);

        // Mantem o middleware original, mas impede
        // que a validacao CSRF seja ignorada nos testes.
        $this->app->bind(
            ValidateCsrfToken::class,
            function ($app) {

                return new class(
                    $app,
                    $app->make(Encrypter::class)
                ) extends ValidateCsrfToken {

                    protected function runningUnitTests()
                    {
                        return false;
                    }
                };
            }
        );
    }

    /**
     * Simula requisicoes originadas pelo Front-End.
     */
    private function configurarFrontend(): void
    {
        $this->withHeaders([
            'Origin' => 'http://127.0.0.1:5500',
            'Referer' => 'http://127.0.0.1:5500/frontend/',
            'Accept' => 'application/json',
        ]);

        $this->withCredentials();
    }

    /**
     * Define os cenarios de validacao CSRF.
     */
    public static function cenariosCsrf(): iterable
    {
        yield 'token ausente sem fetch metadata' => [
            'ausente',
            false,
            419,
        ];

        yield 'token ausente em same-site' => [
            'ausente',
            true,
            419,
        ];

        yield 'token incorreto' => [
            'incorreto',
            true,
            419,
        ];

        yield 'token criptografado invalido' => [
            'criptografado-invalido',
            true,
            419,
        ];

        yield 'token criptografado valido' => [
            'valido',
            true,
            200,
        ];
    }

    /**
     * Valida a protecao CSRF durante o login
     * utilizando cookies emitidos pelo Sanctum.
     */
    #[DataProvider('cenariosCsrf')]
    public function test_login_respeita_protecao_csrf(
        string $cenario,
        bool $sameSite,
        int $statusEsperado
    ): void {
        $usuario = User::factory()->create([
            'password' => Hash::make(self::SENHA),
        ]);

        $this->configurarFrontend();

        // Inicializa uma sessao pelo endpoint oficial.
        $respostaCsrf = $this->getJson(
            '/sanctum/csrf-cookie'
        );

        $respostaCsrf->assertNoContent();

        $cookieSessao = $respostaCsrf->getCookie(
            config('session.cookie')
        );

        // Recupera o cookie XSRF-TOKEN exatamente
        // como foi emitido na resposta HTTP.
        $cookieCsrf = collect(
            $respostaCsrf->baseResponse
                ->headers
                ->getCookies()
        )->first(
            fn ($cookie) =>
                $cookie->getName() === 'XSRF-TOKEN'
        );

        $this->assertNotNull($cookieSessao);
        $this->assertNotNull($cookieCsrf);

        $this->withCookie(
            config('session.cookie'),
            $cookieSessao->getValue()
        );

        if ($sameSite) {
            $this->withHeader(
                'Sec-Fetch-Site',
                'same-site'
            );
        }

        // Configura o token conforme o cenario.
        if ($cenario === 'incorreto') {

            $this->withHeader(
                'X-CSRF-TOKEN',
                'token-ficticio-incorreto'
            );
        }

        if ($cenario === 'criptografado-invalido') {

            $this->withHeader(
                'X-XSRF-TOKEN',
                'token-criptografado-invalido'
            );
        }

        if ($cenario === 'valido') {

            $this->withHeader(
                'X-XSRF-TOKEN',
                $cookieCsrf->getValue()
            );
        }

        $resposta = $this->postJson(
            '/api/login',
            [
                'email' => $usuario->email,
                'password' => self::SENHA,
            ]
        );

        $resposta->assertStatus($statusEsperado);

        if ($statusEsperado === 419) {

            $this->assertGuest('web');

            $resposta->assertJsonMissingPath('token');

            $this->assertTrue(
                $resposta->baseResponse->headers
                    ->hasCacheControlDirective('no-store')
            );

        } else {

            $resposta
                ->assertJsonPath(
                    'tipo_autenticacao',
                    'session'
                )
                ->assertJsonPath(
                    'user.id',
                    $usuario->id
                )
                ->assertJsonMissingPath('token');

            $this->assertAuthenticatedAs(
                $usuario,
                'web'
            );
        }

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    /**
     * Define os cenarios de logout por sessao.
     */
    public static function cenariosLogout(): iterable
    {
        yield 'logout sem token csrf' => [
            false,
            419,
        ];

        yield 'logout com token csrf valido' => [
            true,
            200,
        ];
    }

    /**
     * Garante que operacoes autenticadas por sessao
     * tambem estejam protegidas contra CSRF.
     */
    #[DataProvider('cenariosLogout')]
    public function test_logout_por_sessao_exige_csrf(
        bool $enviarToken,
        int $statusEsperado
    ): void {
        $usuario = User::factory()->create();

        $manager = new SessionManager($this->app);

        $sessao = $manager->driver('database');

        $sessao->start();

        $chave = Auth::guard('web')->getName();

        $sessao->put(
            $chave,
            $usuario->id
        );

        $idSessao = $sessao->getId();

        $tokenCsrf = $sessao->token();

        $sessao->save();

        $this->assertDatabaseHas('sessions', [
            'id' => $idSessao,
        ]);

        $this->configurarFrontend();

        $this->withCookie(
            config('session.cookie'),
            $idSessao
        );

        $this->withHeader(
            'Sec-Fetch-Site',
            'same-site'
        );

        if ($enviarToken) {

            $this->withHeader(
                'X-CSRF-TOKEN',
                $tokenCsrf
            );
        }

        $resposta = $this->postJson(
            '/api/logout'
        );

        $resposta->assertStatus($statusEsperado);

        if ($enviarToken) {

            $this->assertDatabaseMissing('sessions', [
                'id' => $idSessao,
            ]);

            $this->assertGuest('web');

        } else {

            // A requisicao bloqueada nao deve
            // invalidar a sessao autenticada.
            $this->assertDatabaseHas('sessions', [
                'id' => $idSessao,
            ]);

            $novaInstancia = (
                new SessionManager($this->app)
            )->driver('database');

            $novaInstancia->setId($idSessao);

            $novaInstancia->start();

            $this->assertSame(
                $usuario->id,
                $novaInstancia->get($chave)
            );
        }
    }

    /**
     * Preserva a autenticacao por Bearer Token
     * em requisicoes que nao utilizam sessao.
     */
    public function test_logout_bearer_independe_de_csrf(): void
    {
        $usuario = User::factory()->create();

        $token = $usuario->createToken(
            'teste-csrf',
            ['*'],
            now()->addMinutes(120)
        );

        $idToken = $token->accessToken->id;

        $this->withToken(
            $token->plainTextToken
        )
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseMissing(
            'personal_access_tokens',
            [
                'id' => $idToken,
            ]
        );

        $this->assertGuest('web');
    }
}