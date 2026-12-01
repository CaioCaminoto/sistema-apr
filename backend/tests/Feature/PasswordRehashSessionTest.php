<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordRehashSessionTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA = 'Minha senha segura de teste 2026!';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'hashing.driver' => 'bcrypt',
            'hashing.bcrypt.rounds' => 6,
            'sanctum.stateful' => ['127.0.0.1:5500'],
        ]);

        Hash::driver('bcrypt')->setRounds(6);

        // Simula uma requisicao originada pelo Front-End.
        $this->withHeaders([
            'Origin' => 'http://127.0.0.1:5500',
            'Referer' => 'http://127.0.0.1:5500/frontend/',
            'Accept' => 'application/json',
        ]);
    }

    /**
     * Cria um usuario com hash desatualizado
     * no banco isolado de testes.
     */
    private function criarUsuarioComHashAntigo(): User
    {
        $user = User::factory()->create([
            'password' => Hash::make(self::SENHA),
        ]);

        $hashAntigo = Hash::make(
            self::SENHA,
            ['rounds' => 4]
        );

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'password' => $hashAntigo,
            ]);

        $user->refresh();

        $this->assertTrue(
            Hash::needsRehash($user->password)
        );

        return $user;
    }

    /**
     * Verifica o rehash durante a autenticacao
     * por sessao do Front-End.
     */
    public function test_login_por_sessao_atualiza_hash_antigo(): void
    {
        $user = $this->criarUsuarioComHashAntigo();

        $hashAntigo = $user->password;

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('tipo_autenticacao', 'session')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonMissingPath('token')
            ->assertJsonMissingPath('user.password')
            ->assertCookie(config('session.cookie'));

        $user->refresh();

        // Confirma que o hash foi atualizado.
        $this->assertNotSame(
            $hashAntigo,
            $user->password
        );

        // Confirma que a senha original continua valida.
        $this->assertTrue(
            Hash::check(
                self::SENHA,
                $user->password
            )
        );

        // Confirma que o novo hash esta atualizado.
        $this->assertFalse(
            Hash::needsRehash($user->password)
        );

        // Confirma a autenticacao pelo guard web.
        $this->assertAuthenticatedAs($user, 'web');

        // Nenhum Bearer Token deve ser criado.
        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    /**
     * Uma senha incorreta nao deve criar uma sessao
     * nem atualizar o hash armazenado.
     */
    public function test_senha_incorreta_nao_atualiza_hash_nem_cria_sessao(): void
    {
        $user = $this->criarUsuarioComHashAntigo();

        $hashOriginal = $user->password;

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'Senha incorreta de teste',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email'])
            ->assertJsonMissingPath('token');

        $user->refresh();

        // O hash original deve permanecer intacto.
        $this->assertSame(
            $hashOriginal,
            $user->password
        );

        $this->assertTrue(
            Hash::needsRehash($user->password)
        );

        // Nenhuma autenticacao deve ser estabelecida.
        $this->assertGuest('web');

        // Nenhum token deve ser criado.
        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }
}
