<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordRehashTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA = 'Minha senha segura 2026!';

    /**
     * Configura o algoritmo utilizado nos testes.
     */
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'hashing.driver' => 'bcrypt',
            'hashing.bcrypt.rounds' => 6,
        ]);

        Hash::driver('bcrypt')->setRounds(6);
    }

    /**
     * Cria um usuario com hash antigo.
     *
     * Simula uma conta cadastrada antes da
     * atualizacao da politica de hashing.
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

        // Simula um hash legado diretamente
        // no banco isolado de testes.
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
     * Um login valido deve atualizar um hash antigo.
     */
    public function test_login_atualiza_hash_antigo(): void
    {
        $user = $this->criarUsuarioComHashAntigo();

        $hashAntigo = $user->password;

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ])
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonMissingPath('user.password');

        $user->refresh();

        $this->assertNotSame(
            $hashAntigo,
            $user->password
        );

        $this->assertTrue(
            Hash::check(
                self::SENHA,
                $user->password
            )
        );

        $this->assertFalse(
            Hash::needsRehash($user->password)
        );
    }

    /**
     * Um hash atualizado nao deve ser alterado.
     */
    public function test_login_preserva_hash_atualizado(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make(self::SENHA),
        ]);

        $hashOriginal = $user->password;

        $this->assertFalse(
            Hash::needsRehash($hashOriginal)
        );

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ])->assertOk();

        $user->refresh();

        $this->assertSame(
            $hashOriginal,
            $user->password
        );
    }

    /**
     * Uma senha incorreta nao deve atualizar o hash.
     */
    public function test_senha_incorreta_nao_atualiza_hash(): void
    {
        $user = $this->criarUsuarioComHashAntigo();

        $hashOriginal = $user->password;

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'Senha incorreta de teste',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $user->refresh();

        $this->assertSame(
            $hashOriginal,
            $user->password
        );

        $this->assertTrue(
            Hash::needsRehash($user->password)
        );

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }

    /**
     * O usuario deve conseguir autenticar novamente
     * utilizando a mesma senha depois do rehash.
     */
    public function test_novo_login_funciona_apos_rehash(): void
    {
        $user = $this->criarUsuarioComHashAntigo();

        $hashAntigo = $user->password;

        // Primeiro login.
        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ])->assertOk();

        $user->refresh();

        $hashAtualizado = $user->password;

        $this->assertNotSame(
            $hashAntigo,
            $hashAtualizado
        );

        $this->assertFalse(
            Hash::needsRehash($hashAtualizado)
        );

        // Segundo login utilizando a mesma senha.
        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA,
        ])
            ->assertOk()
            ->assertJsonPath('user.id', $user->id);

        $user->refresh();

        $this->assertSame(
            $hashAtualizado,
            $user->password
        );
    }
}
