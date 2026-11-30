<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Session\SessionManager;
use Illuminate\Session\Store;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SessionLifecycleSecurityTest extends TestCase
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
            'session.http_only' => true,
            'session.same_site' => 'lax',
            'sanctum.stateful' => ['127.0.0.1:5500'],
        ]);

        $this->withHeaders([
            'Origin' => 'http://127.0.0.1:5500',
            'Referer' => 'http://127.0.0.1:5500/frontend/',
            'Accept' => 'application/json',
        ]);
    }

    /**
     * Cria uma instancia independente de sessao.
     */
    private function criarSessao(?string $id = null): Store
    {
        $manager = new SessionManager($this->app);

        $sessao = $manager->driver('database');

        if ($id !== null) {
            $sessao->setId($id);
        }

        $sessao->start();

        return $sessao;
    }

    /**
     * Define os cenarios de autenticacao.
     */
    public static function operacoesAutenticacao(): iterable
    {
        yield 'login' => ['/api/login', 200];

        yield 'cadastro' => ['/api/register', 201];
    }

    /**
     * Garante a renovacao do identificador
     * da sessao e do token CSRF na autenticacao.
     */
    #[DataProvider('operacoesAutenticacao')]
    public function test_autenticacao_regenera_sessao(
        string $rota,
        int $statusEsperado
    ): void {
        $email = 'sessao@example.com';

        if ($rota === '/api/login') {

            User::factory()->create([
                'email' => $email,
                'password' => Hash::make(self::SENHA),
            ]);
        }

        $sessaoAnterior = $this->criarSessao();

        $idAnterior = $sessaoAnterior->getId();

        $csrfAnterior = $sessaoAnterior->token();

        $sessaoAnterior->save();

        $this->assertDatabaseHas('sessions', [
            'id' => $idAnterior,
        ]);

        $dados = [
            'email' => $email,
            'password' => self::SENHA,
        ];

        if ($rota === '/api/register') {
            $dados['name'] = 'Usuario de Teste';
        }

        $resposta = $this->withCredentials()
            ->withCookie(
                config('session.cookie'),
                $idAnterior
            )
            ->postJson($rota, $dados);

        $resposta
            ->assertStatus($statusEsperado)
            ->assertJsonPath(
                'tipo_autenticacao',
                'session'
            )
            ->assertJsonMissingPath('token');

        $usuario = User::query()
            ->where('email', $email)
            ->firstOrFail();

        $cookie = $resposta->getCookie(
            config('session.cookie')
        );

        $this->assertNotNull($cookie);

        $novoId = $cookie->getValue();

        // O identificador precisa ser renovado.
        $this->assertNotSame(
            $idAnterior,
            $novoId
        );

        // A sessao anterior nao deve permanecer.
        $this->assertDatabaseMissing('sessions', [
            'id' => $idAnterior,
        ]);

        // A nova sessao deve estar armazenada.
        $this->assertDatabaseHas('sessions', [
            'id' => $novoId,
            'user_id' => $usuario->id,
        ]);

        $novaSessao = $this->criarSessao($novoId);

        // O token CSRF tambem deve ser renovado.
        $this->assertNotEmpty(
            $novaSessao->token()
        );

        $this->assertNotSame(
            $csrfAnterior,
            $novaSessao->token()
        );

        $chave = Auth::guard('web')->getName();

        $this->assertSame(
            $usuario->id,
            $novaSessao->get($chave)
        );

        $this->assertAuthenticatedAs(
            $usuario,
            'web'
        );

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    /**
     * Garante que o logout renove o token CSRF
     * e elimine a sessao autenticada anterior.
     */
    public function test_logout_regenera_sessao_e_csrf(): void
    {
        $usuario = User::factory()->create();

        $sessaoAnterior = $this->criarSessao();

        $chave = Auth::guard('web')->getName();

        $sessaoAnterior->put(
            $chave,
            $usuario->id
        );

        $idAnterior = $sessaoAnterior->getId();

        $csrfAnterior = $sessaoAnterior->token();

        $sessaoAnterior->save();

        $this->assertDatabaseHas('sessions', [
            'id' => $idAnterior,
        ]);

        $resposta = $this->withCredentials()
            ->withCookie(
                config('session.cookie'),
                $idAnterior
            )
            ->postJson('/api/logout');

        $resposta->assertOk();

        $cookie = $resposta->getCookie(
            config('session.cookie')
        );

        $this->assertNotNull($cookie);

        $novoId = $cookie->getValue();

        $this->assertNotSame(
            $idAnterior,
            $novoId
        );

        $this->assertDatabaseMissing('sessions', [
            'id' => $idAnterior,
        ]);

        $this->assertDatabaseHas('sessions', [
            'id' => $novoId,
            'user_id' => null,
        ]);

        $novaSessao = $this->criarSessao($novoId);

        $this->assertNotEmpty(
            $novaSessao->token()
        );

        $this->assertNotSame(
            $csrfAnterior,
            $novaSessao->token()
        );

        $this->assertFalse(
            $novaSessao->has($chave)
        );

        $this->assertGuest('web');
    }

    /**
     * Define os ambientes simulados.
     */
    public static function ambientesCookies(): iterable
    {
        yield 'desenvolvimento HTTP' => [
            false,
            'http://127.0.0.1:8000',
        ];

        yield 'producao HTTPS' => [
            true,
            'https://127.0.0.1:8000',
        ];
    }

    /**
     * Verifica os atributos dos cookies
     * conforme a configuracao do ambiente.
     */
    #[DataProvider('ambientesCookies')]
    public function test_cookies_respeitam_configuracao(
        bool $secure,
        string $url
    ): void {
        config([
            'session.secure' => $secure,
            'session.path' => '/',
            'session.domain' => null,
        ]);

        $resposta = $this->get(
            $url . '/sanctum/csrf-cookie'
        );

        $resposta->assertNoContent();

        $cookies = collect(
            $resposta->baseResponse
                ->headers
                ->getCookies()
        );

        $sessao = $cookies->first(
            fn ($cookie) =>
                $cookie->getName() === config('session.cookie')
        );

        $csrf = $cookies->first(
            fn ($cookie) =>
                $cookie->getName() === 'XSRF-TOKEN'
        );

        $this->assertNotNull($sessao);
        $this->assertNotNull($csrf);

        // Configuracao HTTPS.
        $this->assertSame(
            $secure,
            $sessao->isSecure()
        );

        $this->assertSame(
            $secure,
            $csrf->isSecure()
        );

        // Protecao contra leitura do cookie de sessao.
        $this->assertTrue($sessao->isHttpOnly());

        // O Front-End precisa ler o cookie CSRF.
        $this->assertFalse($csrf->isHttpOnly());

        // Politica SameSite.
        $this->assertSame(
            'lax',
            $sessao->getSameSite()
        );

        $this->assertSame(
            'lax',
            $csrf->getSameSite()
        );

        // Escopo dos cookies.
        $this->assertSame('/', $sessao->getPath());
        $this->assertSame('/', $csrf->getPath());

        $this->assertEmpty($sessao->getDomain());
        $this->assertEmpty($csrf->getDomain());
    }
}