<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TokenExpirationConfigurationTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA =
        'Minha senha segura de teste 2026!';

    /**
     * Configuracoes invalidas de expiracao.
     */
    public static function expiracoesInvalidas(): array
    {
        return [
            'expiracao igual a zero' => [0],
            'expiracao negativa' => [-120],
        ];
    }

    /**
     * Simula uma requisicao originada pelo Front-End.
     */
    private function configurarAutenticacaoPorSessao(): void
    {
        config([
            'sanctum.stateful' => [
                '127.0.0.1:5500',
            ],
        ]);

        $this->withHeaders([
            'Origin' => 'http://127.0.0.1:5500',
            'Referer' => 'http://127.0.0.1:5500/frontend/',
            'Accept' => 'application/json',
        ]);
    }

    /**
     * Cria um usuario com uma senha conhecida
     * exclusivamente para os testes.
     */
    private function criarUsuario(): User
    {
        return User::factory()->create([
            'password' => Hash::make(self::SENHA),
        ]);
    }

    /**
     * Impede a emissao de tokens durante o login
     * quando a expiracao esta configurada incorretamente.
     */
    #[DataProvider('expiracoesInvalidas')]
    public function test_login_rejeita_expiracao_invalida(
        int $expiracao
    ): void {

        config([
            'sanctum.expiration' => $expiracao,
        ]);

        $usuario = $this->criarUsuario();

        $response = $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => self::SENHA,
        ]);

        $response
            ->assertStatus(503)
            ->assertJsonMissingPath('token');

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
        ]);

        $this->assertGuest('web');
    }

    /**
     * Impede cadastros incompletos quando a emissao
     * de tokens esta indisponivel por configuracao invalida.
     */
    #[DataProvider('expiracoesInvalidas')]
    public function test_cadastro_rejeita_expiracao_invalida(
        int $expiracao
    ): void {

        config([
            'sanctum.expiration' => $expiracao,
        ]);

        $response = $this->postJson('/api/register', [
            'name' => 'Usuario de Teste',
            'email' => 'configuracao@example.com',
            'password' => self::SENHA,
        ]);

        $response
            ->assertStatus(503)
            ->assertJsonMissingPath('token');

        $this->assertDatabaseMissing('users', [
            'email' => 'configuracao@example.com',
        ]);

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        $this->assertGuest('web');
    }

    /**
     * O login por sessao deve permanecer disponivel
     * mesmo com a expiracao de Bearer Tokens invalida.
     */
    #[DataProvider('expiracoesInvalidas')]
    public function test_login_por_sessao_independe_da_expiracao(
        int $expiracao
    ): void {

        config([
            'sanctum.expiration' => $expiracao,
        ]);

        $this->configurarAutenticacaoPorSessao();

        $usuario = $this->criarUsuario();

        $response = $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => self::SENHA,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath(
                'tipo_autenticacao',
                'session'
            )
            ->assertJsonPath(
                'user.id',
                $usuario->id
            )
            ->assertJsonMissingPath('token')
            ->assertJsonMissingPath('user.password')
            ->assertCookie(
                config('session.cookie')
            );

        // Confirma a autenticacao pelo guard web.
        $this->assertAuthenticatedAs(
            $usuario,
            'web'
        );

        // A autenticacao por sessao nao deve
        // criar um Bearer Token.
        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    /**
     * O cadastro por sessao deve permanecer disponivel
     * mesmo com a expiracao de Bearer Tokens invalida.
     */
    #[DataProvider('expiracoesInvalidas')]
    public function test_cadastro_por_sessao_independe_da_expiracao(
        int $expiracao
    ): void {

        config([
            'sanctum.expiration' => $expiracao,
        ]);

        $this->configurarAutenticacaoPorSessao();

        $response = $this->postJson('/api/register', [
            'name' => 'Aluno de Teste',
            'email' => 'sessao@example.com',
            'password' => self::SENHA,
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath(
                'tipo_autenticacao',
                'session'
            )
            ->assertJsonPath(
                'user.role',
                User::ROLE_ALUNO
            )
            ->assertJsonMissingPath('token')
            ->assertJsonMissingPath('user.password')
            ->assertCookie(
                config('session.cookie')
            );

        $usuario = User::query()
            ->where('email', 'sessao@example.com')
            ->firstOrFail();

        $this->assertAuthenticatedAs(
            $usuario,
            'web'
        );

        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'email' => 'sessao@example.com',
            'role' => User::ROLE_ALUNO,
        ]);

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    /**
     * O login deve respeitar uma configuracao
     * valida diferente dos 120 minutos padrao.
     */
    public function test_login_respeita_expiracao_personalizada(): void
    {
        config([
            'sanctum.expiration' => 60,
        ]);

        $this->travelTo(
            now()->startOfSecond()
        );

        try {

            $usuario = $this->criarUsuario();

            $response = $this->postJson('/api/login', [
                'email' => $usuario->email,
                'password' => self::SENHA,
            ]);

            $response
                ->assertOk()
                ->assertJsonPath(
                    'tipo_autenticacao',
                    'bearer'
                )
                ->assertJsonStructure([
                    'user',
                    'token',
                ]);

            $token = $usuario->tokens()->sole();

            $this->assertNotNull(
                $token->expires_at
            );

            $this->assertSame(
                now()
                    ->addMinutes(60)
                    ->getTimestamp(),

                $token->expires_at->getTimestamp()
            );

            $this->assertDatabaseCount(
                'personal_access_tokens',
                1
            );

        } finally {

            $this->travelBack();
        }
    }

    /**
     * O cadastro tambem deve respeitar
     * uma expiracao personalizada valida.
     */
    public function test_cadastro_respeita_expiracao_personalizada(): void
    {
        config([
            'sanctum.expiration' => 60,
        ]);

        $this->travelTo(
            now()->startOfSecond()
        );

        try {

            $response = $this->postJson('/api/register', [
                'name' => 'Aluno de Teste',
                'email' => 'expiracao@example.com',
                'password' => self::SENHA,
            ]);

            $response
                ->assertCreated()
                ->assertJsonPath(
                    'tipo_autenticacao',
                    'bearer'
                )
                ->assertJsonStructure([
                    'user',
                    'token',
                ]);

            $usuario = User::query()
                ->where(
                    'email',
                    'expiracao@example.com'
                )
                ->firstOrFail();

            $token = $usuario->tokens()->sole();

            $this->assertNotNull(
                $token->expires_at
            );

            $this->assertSame(
                now()
                    ->addMinutes(60)
                    ->getTimestamp(),

                $token->expires_at->getTimestamp()
            );

            $this->assertDatabaseCount(
                'personal_access_tokens',
                1
            );

        } finally {

            $this->travelBack();
        }
    }
}
