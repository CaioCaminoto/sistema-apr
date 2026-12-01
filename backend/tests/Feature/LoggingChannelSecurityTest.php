<?php

namespace Tests\Feature;

use App\Logging\SanitizarExcecoes;
use Illuminate\Support\Facades\Log;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\TestHandler;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class LoggingChannelSecurityTest extends TestCase
{
    public static function canaisLocais(): array
    {
        return [
            'monthly' => ['monthly'],
            'stderr' => ['stderr'],
            'syslog' => ['syslog'],
            'errorlog' => ['errorlog'],
        ];
    }

    public static function canaisExternos(): array
    {
        return [
            'slack' => ['slack'],
            'papertrail' => ['papertrail'],
        ];
    }

    private function configurarHandler(string $canal): TestHandler
    {
        Log::forgetChannel($canal);

        $handler = new TestHandler();

        Log::channel($canal)->getLogger()->setHandlers([$handler]);

        return $handler;
    }

    private function verificarRegistros(string $canal): void
    {
        $handler = $this->configurarHandler($canal);

        Log::channel($canal)->warning('Operacao {operacao}, token {token}', [
            'operacao' => 'teste',
            'token' => 'TOKEN_FICTICIO_CANAL',
            'headers' => [
                'Authorization' => 'CREDENCIAL_FICTICIA_CANAL',
            ],
        ]);

        Log::channel($canal)->error('DETALHE_INTERNO_FICTICIO_CANAL', [
            'exception' => new RuntimeException('DETALHE_INTERNO_FICTICIO_CANAL'),
            'password' => 'SENHA_FICTICIA_CANAL',
        ]);

        $registros = $handler->getRecords();
        $this->assertCount(2, $registros);

        $aviso = $registros[0];
        $erro = $registros[1];
        $formatter = new LineFormatter();

        $this->assertSame('teste', $aviso->context['operacao']);
        $this->assertSame('[REDACTED]', $aviso->context['token']);
        $this->assertSame('[REDACTED]', $aviso->context['headers']['Authorization']);
        $this->assertStringNotContainsString('TOKEN_FICTICIO_CANAL', $formatter->format($aviso));
        $this->assertStringNotContainsString('CREDENCIAL_FICTICIA_CANAL', $formatter->format($aviso));

        $this->assertSame('Excecao interna registrada.', $erro->message);
        $this->assertSame(RuntimeException::class, $erro->context['tipo']);
        $this->assertArrayNotHasKey('exception', $erro->context);
        $this->assertStringNotContainsString('DETALHE_INTERNO_FICTICIO_CANAL', $formatter->format($erro));
        $this->assertStringNotContainsString('SENHA_FICTICIA_CANAL', $formatter->format($erro));
    }

    #[DataProvider('canaisLocais')]
    public function test_canal_local_sanitiza_registros(string $canal): void
    {
        $this->verificarRegistros($canal);
    }

    #[DataProvider('canaisExternos')]
    public function test_canal_externo_configura_sanitizacao_sem_conexao(string $canal): void
    {
        // Verifica apenas a configuracao, sem criar handlers de rede.
        $this->assertContains(
            SanitizarExcecoes::class,
            config("logging.channels.{$canal}.tap", [])
        );
    }

    public function test_stack_com_multiplos_canais_preserva_sanitizacao(): void
    {
        config(['logging.channels.stack.channels' => ['monthly', 'stderr']]);

        // Evita qualquer escrita nos destinos reais, inclusive durante a composicao.
        $this->configurarHandler('monthly');
        $this->configurarHandler('stderr');

        $this->verificarRegistros('stack');
    }
}