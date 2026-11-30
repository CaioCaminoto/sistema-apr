<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordWhitespaceSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Senha ficticia com espacos nas extremidades.
     */
    private const SENHA = '  MinhaSenhaDeTeste2026!  ';

    /**
     * Garante que o cadastro preserve os espacos
     * existentes no inicio e no final da senha.
     */
    public function test_cadastro_preserva_espacos_na_senha(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Usuario de Teste',
            'email' => 'espacos@example.com',
            'password' => self::SENHA,
        ])->assertCreated();

        $usuario = User::query()
            ->where('email', 'espacos@example.com')
            ->firstOrFail();

        // A senha original deve corresponder ao hash.
        $this->assertTrue(
            Hash::check(
                self::SENHA,
                $usuario->password
            )
        );

        // A senha sem os espacos deve ser diferente.
        $this->assertFalse(
            Hash::check(
                trim(self::SENHA),
                $usuario->password
            )
        );
    }

    /**
     * Permite o login quando a senha e informada
     * exatamente como foi cadastrada.
     */
    public function test_login_aceita_senha_com_espacos_originais(): void
    {
        $usuario = User::factory()->create([
            'email' => 'espacos@example.com',
            'password' => Hash::make(self::SENHA),
        ]);

        $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => self::SENHA,
        ])
            ->assertOk()
            ->assertJsonStructure([
                'token',
                'user',
            ])
            ->assertJsonPath(
                'user.id',
                $usuario->id
            )
            ->assertJsonMissingPath('user.password');

        $this->assertDatabaseCount(
            'personal_access_tokens',
            1
        );
    }

    /**
     * Impede o login quando os espacos originais
     * da senha sao removidos.
     */
    public function test_login_rejeita_senha_sem_espacos_originais(): void
    {
        $usuario = User::factory()->create([
            'email' => 'espacos@example.com',
            'password' => Hash::make(self::SENHA),
        ]);

        $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => trim(self::SENHA),
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email',
            ])
            ->assertJsonMissingPath('token');

        // Nenhum token deve ser emitido.
        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        $this->assertGuest('web');
    }
}
