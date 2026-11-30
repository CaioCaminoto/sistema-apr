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
        // Preserva o hasher real antes da simulacao.
        $hasher = Hash::driver('bcrypt');

        // Cria um usuario no banco isolado de testes.
        $user = User::factory()->create([
            'password' => $hasher->make(
                self::SENHA_ANTIGA
            ),
        ]);

        // Simula um hash legado.
        $hashAntigo = $hasher->make(
            self::SENHA_ANTIGA,
            ['rounds' => 4]
        );

        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'password' => $hashAntigo,
            ]);

        $user->refresh();

        // Confirma que o hash precisa ser atualizado.
        $this->assertTrue(
            $hasher->needsRehash($user->password)
        );

        // Prepara uma nova senha.
        $hashNovaSenha = $hasher->make(
            self::SENHA_NOVA
        );

        $alteracaoSimulada = false;

        // Preserva a verificacao criptografica real.
        Hash::shouldReceive('check')
            ->andReturnUsing(
                fn ($senha, $hash) =>
                    $hasher->check($senha, $hash)
            )
            ->byDefault();

        // Preserva a verificacao real de rehash.
        Hash::shouldReceive('needsRehash')
            ->andReturnUsing(
                fn ($hash) =>
                    $hasher->needsRehash($hash)
            )
            ->byDefault();

        // Intercepta a geracao do novo hash.
        //
        // A simulacao ocorre antes da transacao
        // iniciada pelo AuthController.
        Hash::shouldReceive('make')
            ->once()
            ->with(self::SENHA_ANTIGA)
            ->andReturnUsing(
                function ($senha) use (
                    $hasher,
                    $user,
                    $hashNovaSenha,
                    &$alteracaoSimulada
                ): string {

                    // Gera o hash real da senha antiga.
                    $hashRecalculado = $hasher->make(
                        $senha
                    );

                    // Simula outra operacao alterando
                    // a senha antes do bloqueio do usuario.
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update([
                            'password' => $hashNovaSenha,
                        ]);

                    $alteracaoSimulada = true;

                    return $hashRecalculado;
                }
            );

        // Tenta autenticar utilizando a senha antiga.
        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => self::SENHA_ANTIGA,
        ]);

        // Confirma que o conflito foi simulado.
        $this->assertTrue(
            $alteracaoSimulada
        );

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
            $hasher->check(
                self::SENHA_NOVA,
                $user->password
            )
        );

        // A senha anterior nao deve mais ser valida.
        $this->assertFalse(
            $hasher->check(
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