<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Politica restritiva para respostas da API.
     */
    private const CSP =
        "default-src 'none'; "
        . "frame-ancestors 'none'; "
        . "base-uri 'none'; "
        . "form-action 'none'";

    /**
     * Adiciona cabecalhos HTTP de seguranca
     * as respostas da API e do endpoint CSRF.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $response = $next($request);

        // Preserva as demais rotas da aplicacao.
        if (
            !$request->is('api', 'api/*')
            && !$request->is('sanctum/csrf-cookie')
        ) {
            return $response;
        }

        // Impede interpretacoes incorretas
        // do tipo de conteudo da resposta.
        $response->headers->set(
            'X-Content-Type-Options',
            'nosniff'
        );

        // Impede a incorporacao da resposta
        // em frames de outras paginas.
        $response->headers->set(
            'X-Frame-Options',
            'DENY'
        );

        // Impede o compartilhamento de
        // informacoes de referencia.
        $response->headers->set(
            'Referrer-Policy',
            'no-referrer'
        );

        // Aplica uma politica restritiva
        // de seguranca de conteudo.
        $response->headers->set(
            'Content-Security-Policy',
            self::CSP
        );

        return $response;
    }
}