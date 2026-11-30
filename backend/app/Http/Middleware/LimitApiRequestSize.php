<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LimitApiRequestSize
{
    /**
     * Limite de 16 KiB para autenticacao.
     */
    private const LIMITE_AUTH = 16 * 1024;

    /**
     * Limite de 8 MiB para as demais rotas da API.
     */
    private const LIMITE_API = 8 * 1024 * 1024;

    /**
     * Limita o tamanho do corpo das requisicoes
     * recebidas pela API.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // Nao interfere nas demais rotas da aplicacao.
        if (!$request->is('api', 'api/*')) {
            return $next($request);
        }

        // Define o limite de acordo com o endpoint.
        $limite = $request->is(
            'api/login',
            'api/register'
        )
            ? self::LIMITE_AUTH
            : self::LIMITE_API;

        // Verifica o tamanho declarado no cabecalho.
        $tamanhoDeclarado = (int) $request->header(
            'Content-Length',
            '0'
        );

        if ($tamanhoDeclarado > $limite) {
            return $this->respostaLimiteExcedido();
        }

        // Verifica tambem o tamanho real do corpo
        // disponibilizado para a aplicacao.
        $tamanhoReal = strlen(
            $request->getContent()
        );

        if ($tamanhoReal > $limite) {
            return $this->respostaLimiteExcedido();
        }

        return $next($request);
    }

    /**
     * Retorna uma resposta segura quando
     * o limite da requisicao e ultrapassado.
     */
    private function respostaLimiteExcedido(): Response
    {
        return response()->json([
            'message' =>
                'O tamanho da requisicao excede o limite permitido.',
        ], 413);
    }
}
