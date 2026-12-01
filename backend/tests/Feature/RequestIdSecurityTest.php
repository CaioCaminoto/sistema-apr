<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\TestHandler;
use RuntimeException;
use Tests\TestCase;

class RequestIdSecurityTest extends TestCase
{
    private const UUID_V4 = '/\A[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i';

    private function registrarRota(): void
    {
        Route::get('/api/teste-request-id', function () {
            return response()->json(['ok' => true]);
        });
    }

    private function configurarHandler(): TestHandler
    {
        config([
            'logging.default' => 'stack',
            'logging.channels.stack.channels' => ['daily'],
        ]);

        Log::forgetChannel('stack');
        Log::forgetChannel('daily');

        $handler = new TestHandler();

        Log::channel('stack')->getLogger()->setHandlers([$handler]);

        return $handler;
    }

    public function test_resposta_de_sucesso_possui_uuid_v4(): void
    {
        $this->registrarRota();

        $resposta = $this->getJson('/api/teste-request-id')
            ->assertOk()
            ->assertExactJson(['ok' => true])
            ->assertHeader('X-Request-ID');

        $this->assertMatchesRegularExpression(
            self::UUID_V4,
            (string) $resposta->headers->get('X-Request-ID')
        );
    }

    public function test_requisicoes_distintas_recebem_ids_distintos(): void
    {
        $this->registrarRota();

        $primeira = $this->getJson('/api/teste-request-id')->assertOk();
        $segunda = $this->getJson('/api/teste-request-id')->assertOk();

        $id1 = (string) $primeira->headers->get('X-Request-ID');
        $id2 = (string) $segunda->headers->get('X-Request-ID');

        $this->assertMatchesRegularExpression(self::UUID_V4, $id1);
        $this->assertMatchesRegularExpression(self::UUID_V4, $id2);
        $this->assertNotSame($id1, $id2);
    }

    public function test_servidor_nao_confia_em_id_enviado_pelo_cliente(): void
    {
        $this->registrarRota();
        $idCliente = '12345678-1234-4123-8123-123456789abc';

        $resposta = $this->withHeader('X-Request-ID', $idCliente)
            ->getJson('/api/teste-request-id')
            ->assertOk();

        $id = (string) $resposta->headers->get('X-Request-ID');

        $this->assertMatchesRegularExpression(self::UUID_V4, $id);
        $this->assertNotSame($idCliente, $id);
    }

    public function test_rota_inexistente_preserva_identificador(): void
    {
        $resposta = $this->getJson('/api/teste-request-id-inexistente')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Recurso nao encontrado.']);

        $this->assertMatchesRegularExpression(
            self::UUID_V4,
            (string) $resposta->headers->get('X-Request-ID')
        );
    }

    public function test_erro_de_validacao_preserva_identificador_e_erros(): void
    {
        Route::get('/api/teste-request-id-validacao', function () {
            throw ValidationException::withMessages([
                'campo' => ['Campo invalido.'],
            ]);
        });

        $resposta = $this->getJson('/api/teste-request-id-validacao')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['campo']);

        $this->assertMatchesRegularExpression(
            self::UUID_V4,
            (string) $resposta->headers->get('X-Request-ID')
        );
    }

    public function test_excecao_sanitizada_possui_o_mesmo_id_da_resposta(): void
    {
        $handler = $this->configurarHandler();
        config(['app.debug' => true]);

        Route::get('/api/teste-request-id-excecao', function () {
            throw new RuntimeException('SEGREDO_FICTICIO_REQUEST_ID');
        });

        $resposta = $this->getJson('/api/teste-request-id-excecao')
            ->assertStatus(500)
            ->assertExactJson(['message' => 'Ocorreu um erro interno no servidor.']);

        $id = (string) $resposta->headers->get('X-Request-ID');
        $this->assertMatchesRegularExpression(self::UUID_V4, $id);

        $registros = array_values(array_filter(
            $handler->getRecords(),
            fn ($registro) => $registro->message === 'Excecao interna registrada.'
                && ($registro->context['tipo'] ?? null) === RuntimeException::class
        ));

        $this->assertCount(1, $registros);
        $registro = $registros[0];

        $this->assertSame($id, $registro->context['request_id'] ?? null);
        $this->assertArrayNotHasKey('exception', $registro->context);
        $this->assertStringNotContainsString(
            'SEGREDO_FICTICIO_REQUEST_ID',
            (new LineFormatter())->format($registro)
        );
    }

    public function test_contexto_nao_vaza_para_registro_apos_requisicao(): void
    {
        $handler = $this->configurarHandler();
        $this->registrarRota();

        $this->getJson('/api/teste-request-id')->assertOk();

        Log::warning('Registro posterior independente.');

        $registros = array_values(array_filter(
            $handler->getRecords(),
            fn ($registro) => $registro->message === 'Registro posterior independente.'
        ));

        $this->assertCount(1, $registros);
        $this->assertArrayNotHasKey('request_id', $registros[0]->context);
    }

    public function test_cors_expoe_identificador_ao_frontend_autorizado(): void
    {
        $this->registrarRota();
        $origem = 'http://127.0.0.1:5500';

        // Configuracao apenas em memoria, sem modificar o .env.
        config([
            'cors.paths' => ['api/*', 'sanctum/csrf-cookie'],
            'cors.allowed_origins' => [$origem],
        ]);

        $resposta = $this->withHeader('Origin', $origem)
            ->getJson('/api/teste-request-id')
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', $origem);

        $cabecalhos = array_map(
            fn (string $nome): string => strtolower(trim($nome)),
            explode(',', (string) $resposta->headers->get('Access-Control-Expose-Headers'))
        );

        $this->assertContains('x-request-id', $cabecalhos);
    }
}