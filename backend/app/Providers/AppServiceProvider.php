<?php

namespace App\Providers;

use Closure;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra os servicos da aplicacao.
     */
    public function register(): void
    {
        //
    }

    /**
     * Inicializa os servicos da aplicacao.
     */
    public function boot(): void
    {
        $this->configurarRateLimiting();
    }

    /**
     * Configura os limites de requisicoes da API.
     */
    private function configurarRateLimiting(): void
    {
        // ==========================================
        // PROTECAO DO LOGIN
        // ==========================================

        RateLimiter::for('login', function (Request $request) {

            $email = $request->input('email');

            $email = is_string($email)
                ? mb_strtolower(trim($email))
                : '';

            $ip = $request->ip() ?? 'desconhecido';

            return [

                // Limite geral de requisicoes por IP.
                Limit::perMinute(30)
                    ->by('login-ip:'.$ip)
                    ->response($this->respostaLimiteExcedido(
                        'Muitas tentativas de login. Aguarde antes de tentar novamente.'
                    )),

                // Limite individual por e-mail e IP.
                Limit::perMinute(5)
                    ->by(
                        'login-email-ip:'.
                        hash('sha256', $email.'|'.$ip)
                    )
                    ->response($this->respostaLimiteExcedido(
                        'Limite de tentativas de login atingido. Aguarde antes de tentar novamente.'
                    )),

            ];
        });

        // ==========================================
        // PROTECAO DO CADASTRO
        // ==========================================

        RateLimiter::for('register', function (Request $request) {

            $ip = $request->ip() ?? 'desconhecido';

            return Limit::perMinute(5)
                ->by('register-ip:'.$ip)
                ->response($this->respostaLimiteExcedido(
                    'Muitas tentativas de cadastro. Aguarde antes de tentar novamente.'
                ));
        });

        // ==========================================
        // PROTECAO DAS ROTAS AUTENTICADAS
        // ==========================================

        RateLimiter::for(
            'api-authenticated',
            function (Request $request) {

                $usuario = $request->user();

                // Identifica individualmente cada usuario.
                $identificador = $usuario
                    ? 'user:'.$usuario->getAuthIdentifier()
                    : 'ip:'.($request->ip() ?? 'desconhecido');

                // Consultas nao alteram registros.
                $consulta = in_array(
                    $request->method(),
                    ['GET', 'HEAD'],
                    true
                );

                // ==========================================
                // LIMITE DE CONSULTAS
                // ==========================================

                if ($consulta) {

                    return Limit::perMinute(120)
                        ->by(
                            'api-read:'.$identificador
                        )
                        ->response($this->respostaLimiteExcedido(
                            'Limite de consultas atingido. Aguarde antes de tentar novamente.'
                        ));
                }

                // ==========================================
                // LIMITE DE GRAVACOES
                // ==========================================

                return Limit::perMinute(30)
                    ->by(
                        'api-write:'.$identificador
                    )
                    ->response($this->respostaLimiteExcedido(
                        'Limite de operacoes atingido. Aguarde antes de tentar novamente.'
                    ));
            }
        );
    }

    /**
     * Compartilha a resposta de bloqueio, preservando os cabecalhos.
     */
    private function respostaLimiteExcedido(string $mensagem): Closure
    {
        return static function (Request $request, array $headers) use ($mensagem): JsonResponse {
            return response()->json([
                'message' => $mensagem,
            ], 429, $headers);
        };
    }
}
