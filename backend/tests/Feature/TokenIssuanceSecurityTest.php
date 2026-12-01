<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TokenIssuanceSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA =
        'Minha senha segura de teste 2026!';

    /**
     * Configura o ambiente de testes.
     */
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'sanctum.expiration' => 120,
        ]);
    }

    /**
     * Cria um usuario para os testes de autenticacao.
     */
    private function criarUsuario(): User
    {
        return User::factory()->create([
            'password' => Hash::make(self::SENHA),
        ]);
    }

    /**
     * Um token emitido pelo login deve possuir
     * uma data de expiracao individual.
     */
    public function test_token_emitido_possui_expiracao_individual(): void
    {
        // Fixa o horario para evitar testes instaveis.
        $this->travelTo(now()->startOfSecond());

        $user = $this->criarUsuario();

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ])
            ->assertOk()
            ->assertJsonPath(
                'tipo_autenticacao',
                'bearer'
            )
            ->assertJsonStructure([
                'user',
                'token',
            ]);

        $token = $user->tokens()->sole();

        // O token deve possuir expiracao explicita.
        $this->assertNotNull(
            $token->expires_at
        );

        // A expiracao deve acompanhar a configuracao
        // definida pelo Sanctum.
        $this->assertSame(
            now()
                ->addMinutes(
                    (int) config('sanctum.expiration')
                )
                ->getTimestamp(),
            $token->expires_at->getTimestamp()
        );
    }

    /**
     * O token deve ser armazenado como hash,
     * nunca em texto puro.
     */
    public function test_token_nao_armazenado_em_texto_puro(): void
    {
        $user = $this->criarUsuario();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ]);

        $response
            ->assertOk()
            ->assertJsonStructure(['token']);

        $tokenPublico = $response->json('token');

        $this->assertIsString($tokenPublico);

        $this->assertNotEmpty($tokenPublico);

        $partes = explode('|', $tokenPublico, 2);

        // O Sanctum retorna o identificador
        // seguido do segredo do token.
        $this->assertCount(2, $partes);

        [$identificador, $segredo] = $partes;

        $tokenArmazenado = $user->tokens()->sole();

        // Confirma que o identificador corresponde
        // ao registro armazenado no banco.
        $this->assertSame(
            (string) $tokenArmazenado->id,
            $identificador
        );

        // O segredo original nao deve ser armazenado.
        $this->assertNotSame(
            $segredo,
            $tokenArmazenado->token
        );

        // O token completo tambem nao deve ser armazenado.
        $this->assertNotSame(
            $tokenPublico,
            $tokenArmazenado->token
        );

        // Confirma o armazenamento com SHA-256.
        $this->assertSame(
            hash('sha256', $segredo),
            $tokenArmazenado->token
        );

        // SHA-256 possui 64 caracteres hexadecimais.
        $this->assertMatchesRegularExpression(
            '/^[a-f0-9]{64}$/',
            $tokenArmazenado->token
        );
    }

    /**
     * Um token com expiracao individual vencida
     * deve ser rejeitado, mesmo dentro do prazo global.
     */
    public function test_token_com_expiracao_individual_vencida_e_rejeitado(): void
    {
        $user = $this->criarUsuario();

        $token = $user->createToken(
            'teste-expiracao-individual',
            ['*'],
            now()->subMinute()
        );

        // Confirma que o token ainda esta
        // dentro do prazo global de 120 minutos.
        $this->assertTrue(
            $token->accessToken->created_at->gt(
                now()->subMinutes(120)
            )
        );

        // Mesmo assim, sua expiracao individual
        // deve impedir o acesso.
        $this->withToken($token->plainTextToken)
            ->getJson('/api/user')
            ->assertUnauthorized();
    }

    /**
     * Um token revogado nao deve permitir
     * novas requisicoes autenticadas.
     */
    public function test_token_revogado_nao_permite_acesso(): void
    {
        $user = $this->criarUsuario();

        $token = $user->createToken(
            'teste-revogacao'
        );

        $tokenPublico = $token->plainTextToken;

        // Revoga o token.
        $token->accessToken->delete();

        $this->assertDatabaseMissing(
            'personal_access_tokens',
            [
                'id' => $token->accessToken->id,
            ]
        );

        // O token revogado deve ser rejeitado.
        $this->withToken($tokenPublico)
            ->getJson('/api/user')
            ->assertUnauthorized();
    }

    /**
     * Garante que o cadastro tambem emite tokens
     * com expiracao individual.
     */
    public function test_token_emitido_no_cadastro_possui_expiracao(): void
    {
        $this->travelTo(now()->startOfSecond());

        try {
            $response = $this->postJson('/api/register', [
                'name' => 'Usuario de Teste',
                'email' => 'cadastro@example.com',
                'password' => self::SENHA,
            ]);

            $response
                ->assertCreated()
                ->assertJsonPath('tipo_autenticacao', 'bearer')
                ->assertJsonStructure([
                    'user',
                    'token',
                ]);

            $user = User::query()
                ->where('email', 'cadastro@example.com')
                ->firstOrFail();

            $token = $user->tokens()->sole();

            // Confirma que o cadastro define a expiracao.
            $this->assertNotNull(
                $token->expires_at
            );

            // Confirma que respeita o prazo configurado.
            $this->assertSame(
                now()
                    ->addMinutes(
                        (int) config('sanctum.expiration')
                    )
                    ->getTimestamp(),
                $token->expires_at->getTimestamp()
            );
        } finally {
            $this->travelBack();
        }
    }

    /**
     * A ampliacao da expiracao global nao deve
     * prolongar a validade individual de tokens antigos.
     */
    public function test_aumento_do_prazo_global_nao_prolonga_token(): void
    {
        $this->travelTo(now()->startOfSecond());

        try {
            $user = $this->criarUsuario();

            // Emite um token com validade de 120 minutos.
            $response = $this->postJson('/api/login', [
                'email' => $user->email,
                'password' => self::SENHA,
            ]);

            $response
                ->assertOk()
                ->assertJsonStructure(['token']);

            $tokenPublico = $response->json('token');

            $token = $user->tokens()->sole();

            $this->assertNotNull($token->expires_at);

            $expiracaoOriginal = $token
                ->expires_at
                ->getTimestamp();

            // Simula uma ampliacao do prazo global.
            config([
                'sanctum.expiration' => 240,
            ]);

            // Recarrega os guards com a nova configuracao.
            app('auth')->forgetGuards();

            // Avanca o relogio em 121 minutos.
            $this->travel(121)->minutes();

            // O token ainda estaria dentro do novo
            // prazo global de 240 minutos.
            $this->assertTrue(
                $token->created_at->gt(
                    now()->subMinutes(240)
                )
            );

            // Entretanto, sua validade individual venceu.
            $this->withToken($tokenPublico)
                ->getJson('/api/user')
                ->assertUnauthorized();

            $token->refresh();

            // A expiracao original deve ser preservada.
            $this->assertSame(
                $expiracaoOriginal,
                $token->expires_at->getTimestamp()
            );
        } finally {
            $this->travelBack();
        }
    }

    /**
     * O logout de um usuario nao deve revogar
     * tokens pertencentes a outros usuarios.
     */
    public function test_logout_preserva_tokens_de_outro_usuario(): void
    {
        $primeiroUsuario = $this->criarUsuario();

        $segundoUsuario = $this->criarUsuario();

        $primeiroToken = $primeiroUsuario->createToken(
            'primeira-sessao',
            ['*'],
            now()->addMinutes(120)
        );

        $segundoToken = $segundoUsuario->createToken(
            'segunda-sessao',
            ['*'],
            now()->addMinutes(120)
        );

        // Realiza o logout do primeiro usuario.
        $this->withToken($primeiroToken->plainTextToken)
            ->postJson('/api/logout')
            ->assertOk();

        // Somente o token utilizado deve ser revogado.
        $this->assertDatabaseMissing(
            'personal_access_tokens',
            [
                'id' => $primeiroToken->accessToken->id,
            ]
        );

        // O token do segundo usuario deve permanecer.
        $this->assertDatabaseHas(
            'personal_access_tokens',
            [
                'id' => $segundoToken->accessToken->id,
                'tokenable_id' => $segundoUsuario->id,
                'tokenable_type' => $segundoUsuario->getMorphClass(),
            ]
        );

        $this->assertDatabaseCount(
            'personal_access_tokens',
            1
        );

        // Confirma que nenhum usuario foi excluido.
        $this->assertDatabaseHas('users', [
            'id' => $primeiroUsuario->id,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $segundoUsuario->id,
        ]);
    }
}
