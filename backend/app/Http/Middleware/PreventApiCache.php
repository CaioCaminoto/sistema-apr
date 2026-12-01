<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventApiCache
{
    /**
     * Impede o armazenamento das respostas da API
     * em caches HTTP.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        $response = $next($request);

        // Protege somente a API e o endpoint CSRF.
        if (
            $request->is('api', 'api/*')
            || $request->is('sanctum/csrf-cookie')
        ) {

            $response->headers->set(
                'Cache-Control',
                'no-store, private'
            );

            $response->headers->remove('ETag');

            $response->headers->remove('Last-Modified');
        }

        return $response;
    }
}
