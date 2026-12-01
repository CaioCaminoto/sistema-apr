<?php

namespace App\Services;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmissorAutenticacao
{
    /**
     * Valida a configuracao de expiracao dos tokens.
     *
     * A autenticacao por sessao nao depende
     * da expiracao dos Bearer Tokens.
     *
     * Retorna null exclusivamente para autenticacao
     * por sessao.
     */
    public function obterExpiracaoToken(
        Request $request
    ): ?int {

        // Preserva a autenticacao por sessao.
        if ($request->hasSession()) {

            return null;
        }

        // Obtem a configuracao do Sanctum.
        $expiracao = config('sanctum.expiration');

        // Aplica o principio Fail Closed.
        if (
            ! is_int($expiracao)
            || $expiracao <= 0
        ) {

            abort(
                503,
                'Servico de autenticacao temporariamente indisponivel.'
            );
        }

        return $expiracao;
    }

    /**
     * Autenticacao por sessao ou Bearer Token.
     *
     * Utiliza UserResource para controlar os
     * atributos retornados ao cliente.
     *
     * Recebe a expiracao previamente validada.
     */
    public function responderAutenticacao(
        Request $request,
        User $user,
        ?int $expiracao,
        int $status = 200
    ): JsonResponse {

        // Filtra os dados autorizados do usuario.
        $dadosUsuario = (new UserResource($user))
            ->resolve($request);

        // O valor null representa autenticacao por sessao.
        if ($expiracao === null) {

            Auth::guard('web')->login($user);

            // Protecao contra Session Fixation.
            $request->session()->regenerate();

            return response()->json([
                'user' => $dadosUsuario,
                'tipo_autenticacao' => 'session',
            ], $status);
        }

        // Emite um Bearer Token com expiracao individual.
        //
        // A expiracao ja foi validada anteriormente.
        //
        // O Sanctum armazena apenas o hash do segredo.
        // O token em texto puro e retornado ao cliente
        // somente no momento de sua emissao.
        $token = $user
            ->createToken(
                'auth_token',
                ['*'],
                now()->addMinutes($expiracao)
            )
            ->plainTextToken;

        return response()->json([
            'user' => $dadosUsuario,
            'token' => $token,
            'tipo_autenticacao' => 'bearer',
        ], $status);
    }
}
