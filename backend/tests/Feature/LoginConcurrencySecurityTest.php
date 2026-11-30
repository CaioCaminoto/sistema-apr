<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoginConcurrencySecurityTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA_ANTIGA =
        'Minha senha antiga de teste 2026!';

    private const SENHA_NOVA =
        'Minha nova senha de teste 2026!';

    /**
     * Tipos de autenticacao suportados pela API.
     */
    public static function tiposAutenticacao(): array
    {
        return [
            'bearer token' => [false],
            'sessao web' => [true],
        ];
    }

    /**
     * Configura uma requisicao originada pelo Front-End.
     */
    private function configurarSessao(): void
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
     * Impede a autenticacao com uma senha modificada
     * apos sua verificacao inicial.
     *
     * O teste cobre hashes atualizados, ou seja,
     * hashes que nao necessitam de rehash.
     */
    #[DataProvider('tiposAutenticacao')]
    public function test_login_rejeita_senha_alterada_durante_autenticacao(
        bool $usarSessao
    ): void {

        if ($usarSessao) {

            $this->configurarSessao();
        }

        // Preserva o hasher real antes da simulacao.
        $hasher = Hash::driver();

        $usuario = User::factory()->create([
            'password' => $hasher->make(
                self::SENHA_ANTIGA
            ),
        ]);

        $usuario->refresh();

        $hashOriginal = $usuario->password;

        // Garante que o hash nao necessita de rehash.
        $this->assertFalse(
            $hasher->needsRehash($hashOriginal)
        );

        $hashNovaSenha = $hasher->make(
            self::SENHA_NOVA
        );

        $alteracaoSimulada = false;

        // Intercepta a verificacao da senha,
        // preservando a verificacao criptografica real.
        Hash::shouldReceive('check')
            ->atLeast()
            ->once()
            ->andReturnUsing(
                function ($senha, $hash) use (
                    $hasher,
                    $usuario,
                    $hashOriginal,
                    $hashNovaSenha,
                    &$alteracaoSimulada
                ): bool {

                    $senhaValida = $hasher->check(
                        $senha,
                        $hash
                    );

                    // Simula a alteracao somente depois
                    // da verificacao da senha original.
                    if (
                        $senhaValida
                        && $hash === $hashOriginal
                        && !$alteracaoSimulada
                    ) {

                        $alteracaoSimulada = true;

                        DB::table('users')
                            ->where(
                                'id',
                                $usuario->id
                            )
                            ->update([
                                'password' => $hashNovaSenha,
                            ]);
                    }

                    return $senhaValida;
                }
            );

        // Preserva o comportamento real do needsRehash.
        Hash::shouldReceive('needsRehash')
            ->andReturnUsing(
                fn ($hash) =>
                    $hasher->needsRehash($hash)
            )
            ->byDefault();

        // Tenta autenticar utilizando a senha anterior.
        $response = $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => self::SENHA_ANTIGA,
        ]);

        // Confirma que a simulacao realmente ocorreu.
        $this->assertTrue(
            $alteracaoSimulada
        );

        $usuario->refresh();

        // A nova senha deve permanecer armazenada.
        $this->assertSame(
            $hashNovaSenha,
            $usuario->password
        );

        // Confirma que a nova senha continua valida.
        $this->assertTrue(
            $hasher->check(
                self::SENHA_NOVA,
                $usuario->password
            )
        );

        // A senha anterior nao deve mais ser valida.
        $this->assertFalse(
            $hasher->check(
                self::SENHA_ANTIGA,
                $usuario->password
            )
        );

        // A autenticacao deve ser interrompida.
        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email',
            ])
            ->assertJsonMissingPath('token');

        // Nenhum Bearer Token deve ser emitido.
        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        // Nenhuma sessao autenticada deve ser criada.
        $this->assertGuest('web');
    }
}