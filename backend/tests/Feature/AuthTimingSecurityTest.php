<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTimingSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const SENHA =
        'Minha senha segura de teste 2026!';

    /**
     * Verifica se uma tentativa de login com um
     * e-mail inexistente tambem realiza uma
     * verificacao de hash.
     */
    public function test_email_inexistente_executa_verificacao_de_hash(): void
    {
        // Preserva o hasher real para o teste.
        $hasher = Hash::driver();

        // Gera um hash ficticio utilizando
        // a configuracao atual de hashing.
        $hashFicticio = $hasher->make(
            'Senha ficticia exclusiva do teste'
        );

        config([
            'hashing.dummy_hash' => $hashFicticio,
        ]);

        $this->assertFalse(
            $hasher->needsRehash($hashFicticio)
        );

        // Confirma que a verificacao de hash
        // sera executada exatamente uma vez.
        Hash::shouldReceive('check')
            ->once()
            ->with(
                self::SENHA,
                $hashFicticio
            )
            ->andReturnUsing(
                fn ($senha, $hash) => $hasher->check($senha, $hash)
            );

        $this->postJson('/api/login', [
            'email' => 'inexistente@example.com',
            'password' => self::SENHA,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email'])
            ->assertJsonMissingPath('token');

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        $this->assertGuest('web');
    }

    /**
     * Um e-mail inexistente e uma senha incorreta
     * devem produzir a mesma resposta publica.
     */
    public function test_credenciais_invalidas_retornam_respostas_identicas(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make(self::SENHA),
        ]);

        config([
            'hashing.dummy_hash' => Hash::make(
                'Senha ficticia exclusiva do teste'
            ),
        ]);

        $senhaIncorreta = 'Senha incorreta de teste';

        // Tentativa com uma conta existente.
        $contaExistente = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => $senhaIncorreta,
        ]);

        // Tentativa com uma conta inexistente.
        $contaInexistente = $this->postJson('/api/login', [
            'email' => 'inexistente@example.com',
            'password' => $senhaIncorreta,
        ]);

        $contaExistente
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email'])
            ->assertJsonMissingPath('token');

        $contaInexistente
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email'])
            ->assertJsonMissingPath('token');

        // As respostas publicas devem ser iguais.
        $this->assertSame(
            $contaExistente->json(),
            $contaInexistente->json()
        );

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        $this->assertGuest('web');
    }

    /**
     * O hash ficticio nunca deve permitir
     * a autenticacao de uma conta inexistente.
     */
    public function test_hash_ficticio_nunca_autentica_usuario(): void
    {
        $senhaFicticia = 'Senha ficticia de teste 2026!';

        $hashFicticio = Hash::make(
            $senhaFicticia
        );

        config([
            'hashing.dummy_hash' => $hashFicticio,
        ]);

        // Confirma que a senha corresponde ao hash.
        $this->assertTrue(
            Hash::check(
                $senhaFicticia,
                $hashFicticio
            )
        );

        // Mesmo com um hash correspondente,
        // a conta inexistente nao pode autenticar.
        $this->postJson('/api/login', [
            'email' => 'inexistente@example.com',
            'password' => $senhaFicticia,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email'])
            ->assertJsonMissingPath('token')
            ->assertJsonMissingPath('user');

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        $this->assertGuest('web');
    }

    /**
     * Garante que o hash ficticio configurado
     * acompanha a politica atual de hashing.
     */
    public function test_hash_ficticio_compativel_com_configuracao(): void
    {
        $hashFicticio = config('hashing.dummy_hash');

        // Garante que o hash foi configurado.
        $this->assertIsString($hashFicticio);

        $this->assertNotEmpty($hashFicticio);

        // Identifica o algoritmo e suas configuracoes.
        $informacoes = password_get_info($hashFicticio);

        // Confirma que utiliza bcrypt.
        $this->assertSame(
            'bcrypt',
            $informacoes['algoName']
        );

        // Confirma que o custo corresponde
        // a configuracao atual do ambiente.
        $this->assertSame(
            (int) config('hashing.bcrypt.rounds'),
            $informacoes['options']['cost']
        );

        // Confirma que o hash nao precisa de atualizacao.
        $this->assertFalse(
            Hash::needsRehash($hashFicticio)
        );

        // Confirma que o hasher consegue processar
        // o hash configurado normalmente.
        $this->assertFalse(
            Hash::check(
                'Senha invalida exclusiva deste teste',
                $hashFicticio
            )
        );
    }
}
