<?php

use App\Http\Middleware\GerarRequestId;
use App\Http\Middleware\LimitApiRequestSize;
use App\Http\Middleware\PreventApiCache;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Responses\TratamentoExcecoesApi;
use App\Logging\GerenciadorLogSeguro;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\ValidatePostSize;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))

    // ==========================================
    // CONFIGURACAO DAS ROTAS
    // ==========================================

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    // ==========================================
    // CONFIGURACAO DOS MIDDLEWARES
    // ==========================================

    ->withMiddleware(function (Middleware $middleware): void {

        // Reconhece o HTTPS terminado no proxy do Render.
        // Nao confia nos cabecalhos de IP, host ou porta encaminhados.
        if (getenv('RENDER_SERVICE_TYPE') === 'web' && getenv('APP_ENV') === 'production') {
            $middleware->trustProxies(
                at: '*',
                headers: Request::HEADER_X_FORWARDED_PROTO,
            );
        }

        // Protege as respostas da API contra cache HTTP.
        $middleware->prepend(PreventApiCache::class);

        // Adiciona cabecalhos HTTP de seguranca.
        $middleware->prepend(SecurityHeaders::class);

        // Ultimo prepend: executa antes dos outros middlewares globais.
        $middleware->prepend(GerarRequestId::class);

        // Preserva a validacao nativa do PHP e adiciona
        // o limite personalizado antes da normalizacao.
        $middleware->replace(
            ValidatePostSize::class,
            [
                ValidatePostSize::class,
                LimitApiRequestSize::class,
            ]
        );

        // Habilita a autenticacao por sessao via Sanctum.
        $middleware->statefulApi();

        // Registra o middleware de controle de acesso.
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

    })

    // ==========================================
    // TRATAMENTO SEGURO DE EXCECOES
    // ==========================================

    ->withExceptions(function (Exceptions $exceptions): void {

        // Padroniza as respostas de erro da API em JSON.
        $exceptions->shouldRenderJsonWhen(
            TratamentoExcecoesApi::deveRenderizarJson(...)
        );

        // Personaliza as respostas geradas por excecoes.
        $exceptions->respond(
            TratamentoExcecoesApi::responder(...)
        );

    })->create();

// Substitui apenas a resolucao do gerenciador de logs, antes do
// bootstrap do kernel. Mantem as configuracoes e aliases do Laravel.
$app->singleton('log', static fn (Application $app) => new GerenciadorLogSeguro($app));

return $app;