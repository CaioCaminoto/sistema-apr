<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class RegistrationAtomicityTest extends TestCase
{
    use RefreshDatabase;

    private const EMAIL =
        'atomicidade@example.com';

    private const SENHA =
        'Minha senha segura de teste 2026!';

    /**
     * Define os momentos em que uma falha
     * pode ocorrer durante a emissao do token.
     */
    public static function momentosDaFalha(): array
    {
        return [
            'antes da insercao do token' => [false],
            'apos a insercao do token' => [true],
        ];
    }

    /**
     * Identifica uma consulta de insercao
     * na tabela de tokens do Sanctum.
     */
    private function insercaoDeToken(
        string $sql
    ): bool {

        return str_contains(
            strtolower($sql),
            'insert into "personal_access_tokens"'
        );
    }

    /**
     * Garante que uma falha durante a emissao
     * do token desfaça integralmente o cadastro.
     */
    #[DataProvider('momentosDaFalha')]
    public function test_cadastro_realiza_rollback_quando_emissao_falha(
        bool $aposInsercao
    ): void {

        // Utiliza uma configuracao valida.
        //
        // O objetivo deste teste nao e verificar
        // a configuracao da expiracao.
        config([
            'sanctum.expiration' => 120,
        ]);

        $falhaSimulada = false;

        // Simula uma falha antes da gravacao
        // do token no banco de dados.
        if (! $aposInsercao) {

            DB::connection()->beforeExecuting(
                function (string $sql) use (
                    &$falhaSimulada
                ): void {

                    if (! $this->insercaoDeToken($sql)) {

                        return;
                    }

                    $falhaSimulada = true;

                    throw new RuntimeException(
                        'Falha simulada antes da insercao do token.'
                    );
                }
            );

        } else {

            // Simula uma falha depois que o comando
            // de insercao do token foi executado.
            DB::listen(
                function (QueryExecuted $evento) use (
                    &$falhaSimulada
                ): void {

                    if (
                        ! $this->insercaoDeToken(
                            $evento->sql
                        )
                    ) {

                        return;
                    }

                    $falhaSimulada = true;

                    throw new RuntimeException(
                        'Falha simulada apos a insercao do token.'
                    );
                }
            );
        }

        // Tenta cadastrar um novo usuario.
        $response = $this->postJson(
            '/api/register',
            [
                'name' => 'Aluno de Teste',
                'email' => self::EMAIL,
                'password' => self::SENHA,
            ]
        );

        // Confirma que a falha realmente ocorreu.
        $this->assertTrue(
            $falhaSimulada
        );

        // A API nao deve indicar sucesso
        // em uma operacao incompleta.
        $response
            ->assertStatus(500)
            ->assertJsonMissingPath('token');

        // Nenhuma conta deve permanecer cadastrada.
        $this->assertDatabaseMissing('users', [
            'email' => self::EMAIL,
        ]);

        // Nenhum token deve permanecer armazenado.
        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        // Nenhuma sessao autenticada deve existir.
        $this->assertGuest('web');
    }

    /**
     * Permite uma nova tentativa de cadastro
     * apos uma falha temporaria na emissao do token.
     */
    public function test_permite_novo_cadastro_apos_rollback(): void
    {
        config([
            'sanctum.expiration' => 120,
        ]);

        $falhaSimulada = false;

        // Simula uma falha apenas na primeira tentativa.
        DB::listen(
            function (QueryExecuted $evento) use (
                &$falhaSimulada
            ): void {

                if (
                    $falhaSimulada
                    || ! $this->insercaoDeToken($evento->sql)
                ) {

                    return;
                }

                $falhaSimulada = true;

                throw new RuntimeException(
                    'Falha temporaria na emissao do token.'
                );
            }
        );

        // Dados utilizados nas duas tentativas.
        $dados = [
            'name' => 'Aluno de Teste',
            'email' => self::EMAIL,
            'password' => self::SENHA,
        ];

        // PRIMEIRA TENTATIVA
        //
        // A emissao do token falha e toda
        // a operacao deve ser desfeita.
        $primeiraResposta = $this->postJson(
            '/api/register',
            $dados
        );

        $this->assertTrue(
            $falhaSimulada
        );

        $primeiraResposta
            ->assertStatus(500)
            ->assertJsonMissingPath('token');

        $this->assertDatabaseMissing('users', [
            'email' => self::EMAIL,
        ]);

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );

        $this->assertGuest('web');

        // SEGUNDA TENTATIVA
        //
        // A falha temporaria ja foi simulada.
        // O cadastro deve funcionar normalmente.
        $segundaResposta = $this->postJson(
            '/api/register',
            $dados
        );

        $segundaResposta
            ->assertCreated()
            ->assertJsonPath(
                'tipo_autenticacao',
                'bearer'
            )
            ->assertJsonPath(
                'user.email',
                self::EMAIL
            )
            ->assertJsonStructure([
                'user',
                'token',
            ]);

        $usuarioId = $segundaResposta->json(
            'user.id'
        );

        // Confirma que a conta foi criada.
        $this->assertDatabaseHas('users', [
            'id' => $usuarioId,
            'email' => self::EMAIL,
        ]);

        // Confirma que o token pertence ao novo usuario.
        $this->assertDatabaseHas(
            'personal_access_tokens',
            [
                'tokenable_id' => $usuarioId,
                'tokenable_type' => User::class,
            ]
        );

        // Impede contas ou tokens duplicados.
        $this->assertDatabaseCount(
            'users',
            1
        );

        $this->assertDatabaseCount(
            'personal_access_tokens',
            1
        );

        $this->assertGuest('web');
    }
}
