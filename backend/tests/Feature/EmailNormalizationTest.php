<?php

namespace Tests\Feature;

use App\Http\Controllers\AuthController;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class EmailNormalizationTest extends TestCase
{
    use RefreshDatabase;

    // Senha ficticia utilizada exclusivamente nos testes.
    private const SENHA = 'SenhaTeste!2026Abcd';

    /**
     * Cria um usuario ficticio para os testes.
     */
    private function criarUsuario(string $email): User
    {
        return User::factory()->create([
            'email' => $email,
            'password' => Hash::make(self::SENHA),
        ]);
    }

    /**
     * Retorna os dados ficticios de cadastro.
     */
    private function dadosCadastro(string $email): array
    {
        return [
            'name' => 'Usuario de Teste',
            'email' => $email,
            'password' => self::SENHA,
        ];
    }

    /**
     * Teste 1: normalizacao durante o cadastro.
     */
    public function test_cadastro_normaliza_email(): void
    {
        $response = $this->postJson(
            '/api/register',
            $this->dadosCadastro(' ALUNO@Example.com ')
        );

        $response
            ->assertCreated()
            ->assertJsonPath('user.email', 'aluno@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'aluno@example.com',
            'role' => 'aluno',
        ]);
    }

    /**
     * Teste 2: bloqueia duplicacoes por capitalizacao.
     */
    public function test_rejeita_email_duplicado_com_maiusculas(): void
    {
        $this->criarUsuario('aluno@example.com');

        $response = $this->postJson(
            '/api/register',
            $this->dadosCadastro('ALUNO@EXAMPLE.COM')
        );

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('users', 1);
    }

    /**
     * Teste 3: bloqueia duplicacoes com espacos.
     */
    public function test_rejeita_email_duplicado_com_espacos(): void
    {
        $this->criarUsuario('aluno@example.com');

        $response = $this->postJson(
            '/api/register',
            $this->dadosCadastro(' aluno@example.com ')
        );

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('users', 1);
    }

    /**
     * Teste 4: preserva o acesso de usuarios antigos.
     */
    public function test_usuario_antigo_pode_acessar_com_email_normalizado(): void
    {
        $user = $this->criarUsuario('Aluno@Example.com');

        $response = $this->postJson('/api/login', [
            'email' => ' aluno@example.com ',
            'password' => self::SENHA,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('user.id', $user->id);

        // Confirma que o e-mail antigo nao foi alterado.
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'Aluno@Example.com',
        ]);
    }

    /**
     * Teste 5: normalizacao nao ignora a verificacao da senha.
     */
    public function test_email_normalizado_nao_permite_senha_incorreta(): void
    {
        $this->criarUsuario('Aluno@Example.com');

        $response = $this->postJson('/api/login', [
            'email' => 'aluno@example.com',
            'password' => 'SenhaIncorreta!2026',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertGuest();
    }

    /**
     * Teste 6: o banco rejeita duplicacoes
     * independentemente da validacao da API.
     */
    public function test_banco_rejeita_insercao_de_email_equivalente(): void
    {
        $this->criarUsuario('aluno@example.com');

        $this->expectException(
            UniqueConstraintViolationException::class
        );

        DB::transaction(function () {

            DB::table('users')->insert([
                'name' => 'Outro Usuario',
                'email' => ' ALUNO@EXAMPLE.COM ',
                'password' => Hash::make(self::SENHA),
                'role' => 'aluno',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    /**
     * Teste 7: o banco tambem protege atualizacoes.
     */
    public function test_banco_rejeita_atualizacao_para_email_equivalente(): void
    {
        $this->criarUsuario('aluno@example.com');

        $outroUsuario = $this->criarUsuario(
            'outro@example.com'
        );

        $this->expectException(
            UniqueConstraintViolationException::class
        );

        DB::transaction(function () use ($outroUsuario) {

            DB::table('users')
                ->where('id', $outroUsuario->id)
                ->update([
                    'email' => ' ALUNO@EXAMPLE.COM ',
                ]);
        });
    }

    /**
     * Teste 8: tratamento de conflito de unicidade
     * ocorrido depois da validacao do cadastro.
     */
    public function test_controller_trata_conflito_de_unicidade(): void
    {
        $dados = $this->dadosCadastro('aluno@example.com');

        $request = new RegisterRequest();

        // Utiliza o validador real do Laravel.
        $validator = validator(
            $dados,
            $request->rules(),
            $request->messages()
        );

        // Valida os dados antes de existir um conflito.
        $validator->validate();

        $request->setValidator($validator);

        $this->assertSame(
            'aluno@example.com',
            $request->validated()['email']
        );

        // Simula um cadastro ocorrido depois da validacao.
        $this->criarUsuario('Aluno@Example.com');

        try {

            app(AuthController::class)->register($request);

            $this->fail(
                'O conflito de unicidade deveria ser rejeitado.'
            );

        } catch (ValidationException $exception) {

            $this->assertSame(422, $exception->status);

            $this->assertArrayHasKey(
                'email',
                $exception->errors()
            );

            $this->assertSame(
                'Este e-mail ja esta cadastrado.',
                $exception->errors()['email'][0]
            );
        }

        $this->assertDatabaseCount('users', 1);
    }
}