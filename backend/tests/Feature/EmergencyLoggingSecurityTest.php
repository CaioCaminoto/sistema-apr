<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class EmergencyLoggingSecurityTest extends TestCase
{
    private const CANAL = 'teste_emergencia_apr';

    private const DRIVER_INVALIDO = 'driver_inexistente_SEGREDO_FICTICIO_INICIALIZACAO';

    private const UUID_V4 = '/\A[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i';

    /**
     * Forca a falha de resolucao de um canal exclusivamente em memoria.
     * O logger emergencial deve escrever apenas no arquivo temporario.
     */
    private function capturarEmergencia(callable $operacao): array
    {
        $arquivo = tempnam(sys_get_temp_dir(), 'apr-emergency-');
        $this->assertNotFalse($arquivo);

        $configuracaoAnterior = config('logging.channels');
        $canais = $configuracaoAnterior;
        $canais['emergency']['path'] = $arquivo;
        $canais[self::CANAL] = [
            'driver' => self::DRIVER_INVALIDO,
        ];

        try {
            config(['logging.channels' => $canais]);
            Log::forgetChannel(self::CANAL);
            Log::forgetChannel('emergency');

            $resultado = $operacao();
            $conteudo = file_get_contents($arquivo);
            $this->assertNotFalse($conteudo);

            return [$conteudo, $resultado];
        } finally {
            Log::forgetChannel(self::CANAL);
            Log::forgetChannel('emergency');
            config(['logging.channels' => $configuracaoAnterior]);

            // Remove somente o arquivo criado por este teste.
            if (is_file($arquivo)) {
                unlink($arquivo);
            }
        }
    }

    public function test_falha_de_inicializacao_nao_expoe_excecao_original(): void
    {
        [$conteudo] = $this->capturarEmergencia(function () {
            Log::channel(self::CANAL);
        });

        $this->assertNotSame('', trim($conteudo));
        $this->assertStringNotContainsString(self::DRIVER_INVALIDO, $conteudo);
        $this->assertStringContainsString('Excecao interna registrada.', $conteudo);
        $this->assertStringContainsString('InvalidArgumentException', $conteudo);
    }

    public function test_logger_emergencial_sanitiza_contexto_sensivel(): void
    {
        [$conteudo] = $this->capturarEmergencia(function () {
            Log::channel(self::CANAL)->warning('evento.emergencial.contexto', [
                'operacao' => 'teste',
                'password' => 'SENHA_FICTICIA_EMERGENCIA',
                'headers' => [
                    'Authorization' => 'TOKEN_FICTICIO_EMERGENCIA',
                ],
            ]);
        });

        $this->assertStringContainsString('evento.emergencial.contexto', $conteudo);
        $this->assertStringNotContainsString('SENHA_FICTICIA_EMERGENCIA', $conteudo);
        $this->assertStringNotContainsString('TOKEN_FICTICIO_EMERGENCIA', $conteudo);
        $this->assertStringContainsString('[REDACTED]', $conteudo);
        $this->assertStringContainsString('teste', $conteudo);
    }

    public function test_logger_emergencial_sanitiza_excecoes_posteriores(): void
    {
        [$conteudo] = $this->capturarEmergencia(function () {
            Log::channel(self::CANAL)->error('DETALHE_FICTICIO_EXCECAO_EMERGENCIA', [
                'exception' => new RuntimeException('DETALHE_FICTICIO_EXCECAO_EMERGENCIA'),
                'token' => 'TOKEN_FICTICIO_EXCECAO_EMERGENCIA',
            ]);
        });

        $this->assertStringNotContainsString('DETALHE_FICTICIO_EXCECAO_EMERGENCIA', $conteudo);
        $this->assertStringNotContainsString('TOKEN_FICTICIO_EXCECAO_EMERGENCIA', $conteudo);
        $this->assertStringContainsString('RuntimeException', $conteudo);
        $this->assertGreaterThanOrEqual(2, substr_count($conteudo, 'Excecao interna registrada.'));
    }

    public function test_logger_emergencial_preserva_request_id_do_servidor(): void
    {
        $idFalso = '12345678-1234-4123-8123-123456789abc';

        Route::get('/api/teste-logger-emergencial', function () use ($idFalso) {
            Log::channel(self::CANAL)->warning('evento.emergencial.request', [
                'request_id' => $idFalso,
            ]);

            return response()->json(['ok' => true]);
        });

        [$conteudo, $resposta] = $this->capturarEmergencia(
            fn () => $this->getJson('/api/teste-logger-emergencial')
        );

        $resposta->assertOk()->assertExactJson(['ok' => true]);
        $resposta->assertHeader('X-Request-ID');
        $id = (string) $resposta->headers->get('X-Request-ID');

        $this->assertMatchesRegularExpression(self::UUID_V4, $id);
        $this->assertNotSame($idFalso, $id);
        $this->assertStringContainsString('evento.emergencial.request', $conteudo);
        $this->assertStringContainsString($id, $conteudo);
        $this->assertStringNotContainsString($idFalso, $conteudo);
    }
}
