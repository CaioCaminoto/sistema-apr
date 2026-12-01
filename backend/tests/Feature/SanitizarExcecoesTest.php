<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\TestHandler;
use RuntimeException;
use Tests\TestCase;

class SanitizarExcecoesTest extends TestCase
{
    /**
     * Configura um handler em memoria para os testes.
     */
    private function configurarHandler(string $canal): TestHandler
    {
        $handler = new TestHandler();

        Log::channel($canal)
            ->getLogger()
            ->setHandlers([$handler]);

        return $handler;
    }

    /**
     * Verifica se os dados sensiveis foram removidos.
     */
    private function verificarSanitizacao(
        TestHandler $handler
    ): void {

        $registros = $handler->getRecords();

        $this->assertCount(1, $registros);

        $registro = $registros[0];

        $this->assertSame(
            'Excecao interna registrada.',
            $registro->message
        );

        $this->assertSame(
            RuntimeException::class,
            $registro->context['tipo']
        );

        $this->assertArrayHasKey(
            'arquivo',
            $registro->context
        );

        $this->assertArrayHasKey(
            'linha',
            $registro->context
        );

        $this->assertArrayNotHasKey(
            'exception',
            $registro->context
        );

        $this->assertArrayNotHasKey(
            'password',
            $registro->context
        );

        $this->assertArrayNotHasKey(
            'token',
            $registro->context
        );

        // Verifica tambem o registro formatado.
        $conteudo = (new LineFormatter())->format(
            $registro
        );

        $this->assertStringNotContainsString(
            'SENHA_FICTICIA_TESTE',
            $conteudo
        );

        $this->assertStringNotContainsString(
            'TOKEN_FICTICIO_TESTE',
            $conteudo
        );

        $this->assertStringNotContainsString(
            'DETALHE_INTERNO_FICTICIO',
            $conteudo
        );
    }

    /**
     * TESTE 01
     * Sanitiza excecoes no canal single.
     */
    public function test_canal_single_sanitiza_excecoes(): void
    {
        $handler = $this->configurarHandler('single');

        Log::channel('single')->error(
            'DETALHE_INTERNO_FICTICIO',
            [
                'exception' => new RuntimeException(
                    'DETALHE_INTERNO_FICTICIO'
                ),
                'password' => 'SENHA_FICTICIA_TESTE',
                'token' => 'TOKEN_FICTICIO_TESTE',
            ]
        );

        $this->verificarSanitizacao($handler);
    }

    /**
     * TESTE 02
     * Sanitiza excecoes no canal daily.
     */
    public function test_canal_daily_sanitiza_excecoes(): void
    {
        $handler = $this->configurarHandler('daily');

        Log::channel('daily')->error(
            'DETALHE_INTERNO_FICTICIO',
            [
                'exception' => new RuntimeException(
                    'DETALHE_INTERNO_FICTICIO'
                ),
                'password' => 'SENHA_FICTICIA_TESTE',
                'token' => 'TOKEN_FICTICIO_TESTE',
            ]
        );

        $this->verificarSanitizacao($handler);
    }

    /**
     * TESTE 03
     * Verifica a sanitizacao no canal stack,
     * utilizando o canal daily.
     */
    public function test_canal_stack_sanitiza_excecoes(): void
    {
        config([
            'logging.default' => 'stack',
            'logging.channels.stack.channels' => [
                'daily',
            ],
        ]);

        Log::forgetChannel('stack');

        $handler = $this->configurarHandler('stack');

        Log::channel('stack')->error(
            'DETALHE_INTERNO_FICTICIO',
            [
                'exception' => new RuntimeException(
                    'DETALHE_INTERNO_FICTICIO'
                ),
                'password' => 'SENHA_FICTICIA_TESTE',
                'token' => 'TOKEN_FICTICIO_TESTE',
            ]
        );

        $this->verificarSanitizacao($handler);
    }

    /**
     * TESTE 04
     * Verifica o tratamento de excecoes
     * reportadas pelo proprio Laravel.
     */
    public function test_excecao_reportada_pelo_laravel_e_sanitizada(): void
    {
        config([
            'logging.default' => 'stack',
            'logging.channels.stack.channels' => [
                'daily',
            ],
        ]);

        Log::forgetChannel('stack');

        $handler = $this->configurarHandler('stack');

        report(
            new RuntimeException(
                'DETALHE_INTERNO_FICTICIO'
            )
        );

        $this->verificarSanitizacao($handler);
    }

    /**
     * TESTE 05
     * Preserva mensagens comuns de logging.
     */
    public function test_preserva_registros_comuns(): void
    {
        $handler = $this->configurarHandler('daily');

        Log::channel('daily')->warning(
            'Aviso ficticio do sistema APR.',
            [
                'operacao' => 'teste',
            ]
        );

        $registros = $handler->getRecords();

        $this->assertCount(1, $registros);

        $this->assertSame(
            'Aviso ficticio do sistema APR.',
            $registros[0]->message
        );

        $this->assertSame(
            'teste',
            $registros[0]->context['operacao']
        );
    }

    /**
     * TESTE 06: remove credenciais de registros comuns.
     */
    public function test_registro_comum_remove_campos_sensiveis(): void
    {
        $handler = $this->configurarHandler('daily');

        Log::channel('daily')->warning('Falha de autenticacao.', [
            'password' => 'SENHA_FICTICIA_06',
            'token' => 'TOKEN_FICTICIO_06',
            'authorization' => 'Bearer CREDENCIAL_FICTICIA_06',
            'cookie' => 'COOKIE_FICTICIO_06',
            'operacao' => 'login',
            'tentativas' => 2,
        ]);

        $registro = $handler->getRecords()[0];
        $conteudo = (new LineFormatter())->format($registro);

        foreach (['SENHA_FICTICIA_06', 'TOKEN_FICTICIO_06',
            'CREDENCIAL_FICTICIA_06', 'COOKIE_FICTICIO_06'] as $segredo) {
            $this->assertStringNotContainsString($segredo, $conteudo);
        }

        $this->assertSame('Falha de autenticacao.', $registro->message);
        $this->assertSame('login', $registro->context['operacao']);
        $this->assertSame(2, $registro->context['tentativas']);
    }

    /**
     * TESTE 07: filtra campos aninhados e variacoes de nomes.
     */
    public function test_sanitiza_campos_aninhados_e_variacoes_de_nomes(): void
    {
        $handler = $this->configurarHandler('single');

        Log::channel('single')->warning('Operacao de teste.', [
            'dados' => [
                'PasswordConfirmation' => 'SEGREDO_ANINHADO_01',
                'access_token' => 'SEGREDO_ANINHADO_02',
                'refreshToken' => 'SEGREDO_ANINHADO_03',
                'X-XSRF-TOKEN' => 'SEGREDO_ANINHADO_04',
                'API_KEY' => 'SEGREDO_ANINHADO_05',
                'senha' => 'SEGREDO_ANINHADO_06',
                'itens' => [
                    ['Set-Cookie' => 'SEGREDO_ANINHADO_07'],
                ],
                'quantidade' => 3,
            ],
        ]);

        $registro = $handler->getRecords()[0];
        $conteudo = (new LineFormatter())->format($registro);

        foreach (range(1, 7) as $numero) {
            $this->assertStringNotContainsString(
                sprintf('SEGREDO_ANINHADO_%02d', $numero),
                $conteudo
            );
        }

        $this->assertSame(3, $registro->context['dados']['quantidade']);
    }

    /**
     * TESTE 08: impede que a interpolacao PSR-3 revele credenciais.
     */
    public function test_interpolacao_nao_revela_campos_sensiveis(): void
    {
        $handler = $this->configurarHandler('daily');

        Log::channel('daily')->warning(
            'Operacao {operacao}; credencial {token}.',
            [
                'operacao' => 'login',
                'token' => 'SEGREDO_INTERPOLACAO_08',
            ]
        );

        $registro = $handler->getRecords()[0];
        $conteudo = (new LineFormatter())->format($registro);

        $this->assertStringNotContainsString('SEGREDO_INTERPOLACAO_08', $conteudo);
        $this->assertStringContainsString('login', $registro->message);
    }

    /**
     * TESTE 09: neutraliza caracteres de controle no texto e contexto.
     */
    public function test_neutraliza_caracteres_de_controle(): void
    {
        $handler = $this->configurarHandler('daily');

        Log::channel('daily')->warning("Aviso\r\nTeste\x1B", [
            'operacao' => "cadastro\nsegunda linha\x00",
        ]);

        $registro = $handler->getRecords()[0];

        $this->assertDoesNotMatchRegularExpression('/[\x00-\x1F\x7F]/', $registro->message);
        $this->assertDoesNotMatchRegularExpression('/[\x00-\x1F\x7F]/', $registro->context['operacao']);
        $this->assertStringContainsString('Aviso', $registro->message);
        $this->assertStringContainsString('cadastro', $registro->context['operacao']);
    }

    /**
     * TESTE 10: objetos arbitrarios nao devem ser serializados no log.
     */
    public function test_nao_registra_conteudo_de_objetos_arbitrarios(): void
    {
        $handler = $this->configurarHandler('daily');

        $objeto = (object) [
            'valor' => 'SEGREDO_OBJETO_10',
        ];

        Log::channel('daily')->warning('Operacao de teste.', [
            'objeto' => $objeto,
            'operacao' => 'teste',
        ]);

        $registro = $handler->getRecords()[0];
        $conteudo = (new LineFormatter())->format($registro);

        $this->assertFalse(is_object($registro->context['objeto'] ?? null));
        $this->assertStringNotContainsString('SEGREDO_OBJETO_10', $conteudo);
        $this->assertSame('teste', $registro->context['operacao']);
    }

    /**
     * TESTE 11: dados extras de processadores tambem sao sanitizados.
     */
    public function test_sanitiza_dados_extras_do_registro(): void
    {
        $handler = $this->configurarHandler('daily');

        Log::channel('daily')->getLogger()->pushProcessor(
            static fn (\Monolog\LogRecord $record): \Monolog\LogRecord => $record->with(
                extra: [
                    'token' => 'SEGREDO_EXTRA_11',
                    'operacao' => 'teste',
                ]
            )
        );

        Log::channel('daily')->warning('Operacao de teste.');

        $registro = $handler->getRecords()[0];
        $conteudo = (new LineFormatter())->format($registro);

        $this->assertStringNotContainsString('SEGREDO_EXTRA_11', $conteudo);
        $this->assertSame('teste', $registro->extra['operacao']);
    }
}