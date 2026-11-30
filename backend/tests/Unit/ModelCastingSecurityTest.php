<?php

namespace Tests\Unit;

use App\Models\Apr;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ModelCastingSecurityTest extends TestCase
{
    private const SENHA =
        'Minha senha segura de teste 2026!';

    /**
     * Garante que atributos sensiveis nao sejam
     * expostos durante a serializacao do usuario.
     */
    public function test_usuario_oculta_atributos_sensiveis(): void
    {
        $usuario = new User([
            'name' => 'Usuario de Teste',
            'email' => 'model@example.com',
            'password' => self::SENHA,
        ]);

        $usuario->setRememberToken(
            'remember-token-exclusivo-de-teste'
        );

        // Confirma que os atributos realmente existem.
        $this->assertNotEmpty(
            $usuario->getAttributes()['password']
        );

        $this->assertNotEmpty(
            $usuario->getAttributes()['remember_token']
        );

        // Verifica a serializacao para array.
        $dadosArray = $usuario->toArray();

        $this->assertArrayNotHasKey(
            'password',
            $dadosArray
        );

        $this->assertArrayNotHasKey(
            'remember_token',
            $dadosArray
        );

        $this->assertSame(
            'model@example.com',
            $dadosArray['email']
        );

        // Verifica tambem a serializacao JSON.
        $dadosJson = json_decode(
            $usuario->toJson(),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $this->assertArrayNotHasKey(
            'password',
            $dadosJson
        );

        $this->assertArrayNotHasKey(
            'remember_token',
            $dadosJson
        );
    }

    /**
     * Garante que o cast hashed converta
     * automaticamente uma senha em texto puro.
     */
    public function test_senha_recebe_hash_automaticamente(): void
    {
        $usuario = new User([
            'password' => self::SENHA,
        ]);

        $hashArmazenado =
            $usuario->getAttributes()['password'];

        // A senha nao pode permanecer em texto puro.
        $this->assertNotSame(
            self::SENHA,
            $hashArmazenado
        );

        // O hash deve representar a senha original.
        $this->assertTrue(
            Hash::check(
                self::SENHA,
                $hashArmazenado
            )
        );
    }

    /**
     * Garante que um hash valido nao seja
     * submetido novamente ao hashing.
     */
    public function test_cast_preserva_hash_existente(): void
    {
        $hashOriginal = Hash::make(
            self::SENHA
        );

        $usuario = new User([
            'password' => $hashOriginal,
        ]);

        $this->assertSame(
            $hashOriginal,
            $usuario->getAttributes()['password']
        );

        $this->assertTrue(
            Hash::check(
                self::SENHA,
                $usuario->password
            )
        );
    }

    /**
     * Garante a conversao correta da data
     * de verificacao de e-mail.
     */
    public function test_data_de_verificacao_possui_cast(): void
    {
        $usuario = new User();

        $usuario->setRawAttributes([
            'email_verified_at' =>
                '2026-11-30 12:30:00',
        ]);

        $this->assertInstanceOf(
            CarbonInterface::class,
            $usuario->email_verified_at
        );

        $this->assertSame(
            '2026-11-30 12:30:00',
            $usuario->email_verified_at
                ->format('Y-m-d H:i:s')
        );
    }

    /**
     * Garante o valor inicial e o tipo inteiro
     * do atributo de versionamento da APR.
     */
    public function test_versao_da_apr_possui_cast_inteiro(): void
    {
        $apr = new Apr();

        // Toda nova APR deve iniciar na versao 1.
        $this->assertSame(
            1,
            $apr->versao
        );

        // Simula um valor recebido do banco.
        $apr->setRawAttributes([
            'versao' => '7',
        ]);

        // O cast deve converter a string em inteiro.
        $this->assertSame(
            7,
            $apr->versao
        );

        // A serializacao deve preservar o tipo.
        $this->assertSame(
            7,
            $apr->toArray()['versao']
        );
    }
}