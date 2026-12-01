<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserResourceSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Atributos permitidos nas respostas da API.
     */
    private const CAMPOS_PERMITIDOS = [
        'id',
        'name',
        'email',
        'role',
        'email_verified_at',
        'created_at',
        'updated_at',
    ];

    /**
     * Cria um usuario e recarrega os atributos
     * definidos automaticamente pelo banco.
     */
    private function criarUsuario(
        array $atributos = []
    ): User {

        $user = User::factory()->create($atributos);

        return $user->refresh();
    }

    /**
     * Verifica os atributos retornados pela API.
     */
    private function assertCamposPermitidos(
        array $dados
    ): void {

        $camposExtras = array_diff(
            array_keys($dados),
            self::CAMPOS_PERMITIDOS
        );

        $this->assertSame(
            [],
            array_values($camposExtras),
            'A resposta contem atributos nao autorizados.'
        );

        foreach (['id', 'name', 'email', 'role'] as $campo) {

            $this->assertArrayHasKey(
                $campo,
                $dados
            );
        }
    }

    /**
     * TESTE 01
     *
     * Verifica os atributos permitidos do perfil.
     */
    public function test_perfil_retorna_somente_campos_permitidos(): void
    {
        $user = $this->criarUsuario();

        $this->assertSame(
            User::ROLE_ALUNO,
            $user->role
        );

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('id', $user->id)
            ->assertJsonPath('name', $user->name)
            ->assertJsonPath('email', $user->email)
            ->assertJsonPath('role', User::ROLE_ALUNO)
            ->assertJsonMissingPath('password')
            ->assertJsonMissingPath('remember_token');

        $this->assertCamposPermitidos(
            $response->json()
        );
    }

    /**
     * TESTE 02
     *
     * Impede a exposicao automatica de novos
     * atributos internos do Model.
     */
    public function test_perfil_nao_expoe_atributos_internos(): void
    {
        $user = $this->criarUsuario();

        // Atributo ficticio, somente em memoria.
        $user->setAttribute(
            'informacao_interna',
            'DADO_INTERNO_FICTICIO'
        );

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonMissingPath('informacao_interna')
            ->assertDontSee('DADO_INTERNO_FICTICIO');

        $this->assertCamposPermitidos(
            $response->json()
        );
    }

    /**
     * TESTE 03
     *
     * Impede a serializacao automatica
     * de relacionamentos carregados.
     */
    public function test_perfil_nao_expoe_relacionamentos(): void
    {
        $user = $this->criarUsuario();

        $user->load([
            'aprs',
            'clientes',
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonMissingPath('aprs')
            ->assertJsonMissingPath('clientes');

        $this->assertCamposPermitidos(
            $response->json()
        );
    }

    /**
     * TESTE 04
     *
     * Verifica os dados retornados no login.
     */
    public function test_login_retorna_campos_permitidos(): void
    {
        $senha = 'Senha ficticia de teste 2026!';

        $user = $this->criarUsuario([
            'password' => Hash::make($senha),
        ]);

        $this->assertSame(
            User::ROLE_ALUNO,
            $user->role
        );

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => $senha,
        ])
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.role', User::ROLE_ALUNO)
            ->assertJsonPath(
                'tipo_autenticacao',
                'bearer'
            )
            ->assertJsonStructure([
                'user',
                'token',
                'tipo_autenticacao',
            ])
            ->assertJsonMissingPath('user.password')
            ->assertJsonMissingPath(
                'user.remember_token'
            );

        $this->assertCamposPermitidos(
            $response->json('user')
        );
    }

    /**
     * TESTE 05
     *
     * Verifica os dados retornados no cadastro.
     */
    public function test_cadastro_retorna_campos_permitidos(): void
    {
        $senha = 'Senha ficticia de cadastro 2026!';

        $response = $this->postJson('/api/register', [
            'name' => 'Usuario de Teste',
            'email' => 'resource@example.com',
            'password' => $senha,
            'password_confirmation' => $senha,
        ])
            ->assertCreated()
            ->assertJsonPath(
                'user.name',
                'Usuario de Teste'
            )
            ->assertJsonPath(
                'user.email',
                'resource@example.com'
            )
            ->assertJsonPath(
                'user.role',
                User::ROLE_ALUNO
            )
            ->assertJsonMissingPath('user.password')
            ->assertJsonMissingPath(
                'user.remember_token'
            );

        $this->assertCamposPermitidos(
            $response->json('user')
        );
    }

    /**
     * TESTE 06
     *
     * Preserva as informacoes do perfil administrativo.
     */
    public function test_perfil_administrativo_preserva_role(): void
    {
        $user = $this->criarUsuario();

        $user->role = User::ROLE_ADMIN;

        $user->save();

        $user->refresh();

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath(
                'role',
                User::ROLE_ADMIN
            )
            ->assertJsonMissingPath('password')
            ->assertJsonMissingPath('remember_token');

        $this->assertCamposPermitidos(
            $response->json()
        );
    }
}
