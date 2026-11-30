<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordRehashConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA_ANTIGA =
        'Minha senha antiga de teste 2026!';

    private const SENHA_NOVA =
        'Minha nova senha de teste 2026!';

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
     * Impede que o rehash sobrescreva uma senha
     * modificada durante uma operacao concorrente.
     */
    public function test_rehash_nao_sobrescreve_senha_alterada(): void
    {
        // Cria um usuario no banco isolado de testes.
        $user = User::factory()->create([
            'password' => Hash::make(self::SENHA_ANTIGA),
        ]);

        // Simula um hash legado.
        $hashAntigo = Hash::make(
            self::SENHA_ANTIGA,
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

        // Prepara uma nova senha.
        $hashNovaSenha = Hash::make(
            self::SENHA_NOVA
        );

        $alteracaoSimulada = false;

        // Intercepta a atualizacao antes de sua execucao.
        DB::connection()->beforeExecuting(
            function (string $sql) use (
                $user,
                $hashNovaSenha,
                &$alteracaoSimulada
            ): void {

                // Impede que a simulacao ocorra novamente.
                if ($alteracaoSimulada) {
                    return;
                }

                $atualizacaoUsuario = preg_match(
                    '/^\s*update\s+["`]?users["`]?\s+set\b/i',
                    $sql
                );

                if (
                    !$atualizacaoUsuario ||
                    !str_contains(
                        strtolower($sql),
                        'password'
                    )
                ) {
                    return;
                }

                $alteracaoSimulada = true;

                // Simula outra operacao alterando a senha
                // antes da conclusao do rehash.
                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'password' => $hashNovaSenha,
                    ]);
            }
        );

        // Tenta autenticar utilizando a senha antiga.
        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA_ANTIGA,
        ]);

        // Confirma que o conflito realmente foi simulado.
        $this->assertTrue($alteracaoSimulada);

        // A autenticacao deve ser interrompida.
        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email'])
            ->assertJsonMissingPath('token');

        $user->refresh();

        // A nova senha deve permanecer intacta.
        $this->assertSame(
            $hashNovaSenha,
            $user->password
        );

        // A nova senha continua valida.
        $this->assertTrue(
            Hash::check(
                self::SENHA_NOVA,
                $user->password
            )
        );

        // A senha anterior nao deve ser mais valida.
        $this->assertFalse(
            Hash::check(
                self::SENHA_ANTIGA,
                $user->password
            )
        );

        // Nenhum token deve ser criado.
        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        // Nenhuma autenticacao web deve ser criada.
        $this->assertGuest('web');
    }
}