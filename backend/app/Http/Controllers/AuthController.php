<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Realiza o cadastro de um novo usuario.
     */
    public function register(
        RegisterRequest $request
    ): JsonResponse {

        $dados = $request->validated();

        // Valida a configuracao antes de criar
        // uma conta que depende da emissao de token.
        $expiracao = $this->obterExpiracaoToken(
            $request
        );

        $user = new User([
            'name' => $dados['name'],
            'email' => $dados['email'],
            'password' => Hash::make($dados['password']),
        ]);

        // Impede a elevacao de privilegios.
        $user->role = User::ROLE_ALUNO;

        try {

            DB::transaction(function () use ($user) {

                $user->save();
            });

        } catch (UniqueConstraintViolationException $exception) {

            // Trata conflitos de unicidade, inclusive
            // cadastros simultaneos de e-mails equivalentes.
            $emailExistente = User::query()
                ->whereRaw(
                    'LOWER(TRIM(email)) = LOWER(TRIM(?))',
                    [$dados['email']]
                )
                ->exists();

            if ($emailExistente) {

                throw ValidationException::withMessages([
                    'email' => [
                        'Este e-mail ja esta cadastrado.',
                    ],
                ]);
            }

            // Preserva o tratamento de outros erros.
            throw $exception;
        }

        return $this->responderAutenticacao(
            $request,
            $user,
            $expiracao,
            201
        );
    }

    /**
     * Autentica um usuario existente.
     *
     * Reduz diferencas de tempo na verificacao
     * de credenciais invalidas.
     *
     * Atualiza automaticamente hashes desatualizados,
     * preservando a integridade das senhas durante
     * operacoes concorrentes.
     */
    public function login(
        LoginRequest $request
    ): JsonResponse {

        $dados = $request->validated();

        // Permite localizar contas antigas,
        // mesmo com diferencas de capitalizacao.
        $user = User::query()
            ->whereRaw(
                'LOWER(TRIM(email)) = LOWER(TRIM(?))',
                [$dados['email']]
            )
            ->first();

        // Utiliza o hash real quando a conta existe.
        // Caso contrario, utiliza um hash ficticio.
        //
        // Isso evita ignorar a verificacao de hash
        // quando o e-mail nao esta cadastrado.
        $hashVerificacao = $user?->password
            ?? config('hashing.dummy_hash');

        // Executa a verificacao independentemente
        // da existencia do usuario.
        $senhaValida = Hash::check(
            $dados['password'],
            $hashVerificacao
        );

        // O hash ficticio nunca pode autenticar
        // uma conta inexistente.
        if (!$user || !$senhaValida) {

            throw ValidationException::withMessages([
                'email' => [
                    'E-mail ou senha incorretos.',
                ],
            ]);
        }

        // Valida a configuracao de expiracao
        // antes de atualizar a senha ou emitir tokens.
        $expiracao = $this->obterExpiracaoToken(
            $request
        );

        // Preserva o hash utilizado na verificacao.
        $hashOriginal = $user->password;

        // Verifica se o hash precisa ser atualizado.
        if (Hash::needsRehash($hashOriginal)) {

            // Gera um novo hash utilizando
            // a configuracao atual da aplicacao.
            $novoHash = Hash::make(
                $dados['password']
            );

            // Atualizacao condicional e atomica.
            //
            // Impede sobrescrever uma senha modificada
            // por outra operacao concorrente.
            $registrosAtualizados = User::query()
                ->whereKey($user->id)
                ->where('password', $hashOriginal)
                ->update([
                    'password' => $novoHash,
                ]);

            // Caso outra operacao tenha modificado
            // o hash, interrompe esta autenticacao.
            if ($registrosAtualizados !== 1) {

                throw ValidationException::withMessages([
                    'email' => [
                        'E-mail ou senha incorretos.',
                    ],
                ]);
            }

            // Atualiza os dados do model em memoria.
            $user->refresh();
        }

        return $this->responderAutenticacao(
            $request,
            $user,
            $expiracao
        );
    }

    /**
     * Valida a configuracao de expiracao dos tokens.
     *
     * A autenticacao por sessao nao depende
     * da expiracao dos Bearer Tokens.
     *
     * Retorna null exclusivamente para autenticacao
     * por sessao.
     */
    private function obterExpiracaoToken(
        Request $request
    ): ?int {

        // Preserva a autenticacao por sessao.
        if ($request->hasSession()) {

            return null;
        }

        // Obtem a configuracao do Sanctum.
        $expiracao = config('sanctum.expiration');

        // Aplica o principio Fail Closed.
        //
        // Nenhum token deve ser emitido quando
        // a configuracao de expiracao for invalida.
        if (
            !is_int($expiracao)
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
    private function responderAutenticacao(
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

    /**
     * Encerra a autenticacao do usuario.
     */
    public function logout(
        Request $request
    ): JsonResponse {

        // Encerra a autenticacao por sessao.
        if (
            $request->hasSession()
            && Auth::guard('web')->check()
        ) {

            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return response()->json([
                'mensagem' => 'Logout realizado com sucesso.',
            ]);
        }

        // Encerra a autenticacao por Bearer Token.
        $request->user()
            ->currentAccessToken()
            ->delete();

        return response()->json([
            'mensagem' => 'Logout realizado com sucesso.',
        ]);
    }
}