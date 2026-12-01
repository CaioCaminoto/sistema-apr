<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class GerarRequestId
{
    public const ATRIBUTO = 'apr.request_id';

    public const UUID_V4 = '/\A[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i';

    public function handle(Request $request, Closure $next): Response
    {
        // Nunca reutiliza o identificador informado em cabecalhos do cliente.
        $id = (string) Str::uuid();
        $request->attributes->set(self::ATRIBUTO, $id);

        try {
            $response = $next($request);
            $response->headers->set('X-Request-ID', $id);

            return $response;
        } finally {
            // Remove o atributo mesmo quando o processamento falhar.
            $request->attributes->remove(self::ATRIBUTO);
        }
    }
}
