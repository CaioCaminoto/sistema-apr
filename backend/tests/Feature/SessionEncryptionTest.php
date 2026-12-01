<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\EncryptedStore;
use Illuminate\Session\SessionManager;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SessionEncryptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'session.driver' => 'database',
            'session.connection' => 'sqlite',
            'session.encrypt' => true,
            'session.lifetime' => 120,
            'sanctum.stateful' => ['127.0.0.1:5500'],
        ]);

        $this->withHeaders([
            'Origin' => 'http://127.0.0.1:5500',
            'Referer' => 'http://127.0.0.1:5500/frontend/',
            'Accept' => 'application/json',
        ]);
    }

    /**
     * Cria uma instancia independente de sessao.
     */
    private function criarSessao(?string $id = null): Store
    {
        $manager = new SessionManager($this->app);

        $session = $manager->driver('database');

        if ($id !== null) {
            $session->setId($id);
        }

        $session->start();

        return $session;
    }

    /**
     * Verifica se os dados sao armazenados
     * de forma criptografada no banco.
     */
    public function test_payload_da_sessao_e_criptografado(): void
    {
        $conteudo = 'informacao-ficticia-de-teste';

        $session = $this->criarSessao();

        $this->assertInstanceOf(
            EncryptedStore::class,
            $session
        );

        $session->put('dados_teste', $conteudo);

        $session->save();

        $payload = DB::connection('sqlite')
            ->table('sessions')
            ->where('id', $session->getId())
            ->value('payload');

        $this->assertNotNull($payload);

        $dados = base64_decode($payload, true);

        $this->assertIsString($dados);

        // O conteudo original nao deve estar
        // presente no payload criptografado.
        $this->assertStringNotContainsString(
            $conteudo,
            $dados
        );

        $descriptografado = Crypt::decrypt($dados);

        $this->assertIsString($descriptografado);

        $this->assertStringContainsString(
            $conteudo,
            $descriptografado
        );
    }

    /**
     * Verifica se a sessao pode ser recuperada
     * por uma nova instancia do gerenciador.
     */
    public function test_sessao_criptografada_pode_ser_recuperada(): void
    {
        $session = $this->criarSessao();

        $session->put('dados_teste', 'sessao-valida');

        $session->save();

        $novaSessao = $this->criarSessao(
            $session->getId()
        );

        $this->assertSame(
            'sessao-valida',
            $novaSessao->get('dados_teste')
        );
    }

    /**
     * Impede autenticacao utilizando uma
     * sessao cujo payload esteja corrompido.
     */
    public function test_payload_invalido_nao_permite_autenticacao(): void
    {
        $user = User::factory()->create();

        $session = $this->criarSessao();

        $chave = Auth::guard('web')->getName();

        $session->put($chave, $user->id);

        $session->save();

        $atualizados = DB::connection('sqlite')
            ->table('sessions')
            ->where('id', $session->getId())
            ->update([
                'user_id' => $user->id,
                'payload' => base64_encode(
                    'payload-invalido-de-teste'
                ),
            ]);

        $this->assertSame(1, $atualizados);

        $this->withCredentials()
            ->withCookie(
                config('session.cookie'),
                $session->getId()
            )
            ->getJson('/api/user')
            ->assertUnauthorized();

        $this->assertGuest('web');
    }

    /**
     * Verifica se o logout remove a sessao
     * criptografada anteriormente autenticada.
     */
    public function test_logout_invalida_sessao_criptografada(): void
    {
        $user = User::factory()->create();

        $session = $this->criarSessao();

        $chave = Auth::guard('web')->getName();

        $session->put($chave, $user->id);

        $session->save();

        $sessionId = $session->getId();

        $this->assertDatabaseHas('sessions', [
            'id' => $sessionId,
        ]);

        $this->withCredentials()
            ->withCookie(
                config('session.cookie'),
                $sessionId
            )
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertGuest('web');

        $this->assertDatabaseMissing('sessions', [
            'id' => $sessionId,
        ]);

        $this->assertDatabaseCount(
            'personal_access_tokens',
            0
        );
    }
}
