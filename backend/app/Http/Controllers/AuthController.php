<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuditoriaService $auditoria
    ) {
    }

    /**
     * Realiza o cadastro de um novo usuario.
     *
     * Garante a atomicidade entre a criacao da conta
     * e a emissao do Bearer Token.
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

            // Garante a atomicidade entre o cadastro
            // e a emissao do Bearer Token.
            $resposta = DB::transaction(function () use (
                $request,
                $user,
                $expiracao
            ): ?JsonResponse {

                // Persiste o novo usuario.
                $user->save();

                // A autenticacao por sessao sera realizada
                // apos a confirmacao da transacao.
                if ($expiracao === null) {

                    return null;
                }

                // Emite o Bearer Token dentro da mesma
                // transacao utilizada para criar o usuario.
                //
                // Caso ocorra uma excecao, o Laravel
                // desfaz as alteracoes no banco.
                return $this->responderAutenticacao(
                    $request,
                    $user,
                    $expiracao,
                    201
                );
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

        // Inicia a autenticacao por sessao somente apos a transacao.
        // No modo Bearer, a resposta ja foi preparada dentro dela.
        $resposta ??= $this->responderAutenticacao(
            $request,
            $user,
            $expiracao,
            201
        );

        $this->auditoria->registrarCadastro(
            (int) $user->id,
            $expiracao === null
        );

        return $resposta;
    }

    /**
     * Autentica um usuario existente.
     *
     * Mitiga Timing Attacks, atualiza hashes
     * desatualizados e protege a autenticacao
     * contra alteracoes concorrentes de senha.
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

            $this->auditoria->registrarLoginInvalido($request->hasSession());

            throw ValidationException::withMessages([
                'email' => [
                    'E-mail ou senha incorretos.',
                ],
            ]);
        }

        // Valida a configuracao de expiracao
        // antes de modificar senhas ou emitir tokens.
        $expiracao = $this->obterExpiracaoToken(
            $request
        );

        // Preserva exatamente o hash utilizado
        // durante a verificacao das credenciais.
        $hashOriginal = $hashVerificacao;

        $novoHash = null;

        // Prepara o novo hash antes da transacao.
        //
        // Evita manter o registro bloqueado durante
        // uma operacao criptografica custosa.
        if (Hash::needsRehash($hashOriginal)) {

            $novoHash = Hash::make(
                $dados['password']
            );
        }

        $credenciaisRejeitadas = false;

        try {
            // Protege a verificacao final e a conclusao
            // da autenticacao dentro de uma transacao.
            $resposta = DB::transaction(function () use (
                $request,
                $user,
                $hashOriginal,
                $novoHash,
                $expiracao,
                &$credenciaisRejeitadas
            ): JsonResponse {

                // Consulta novamente o usuario e bloqueia
                // seu registro contra escritas concorrentes.
                $usuarioBloqueado = User::query()
                    ->whereKey($user->id)
                    ->lockForUpdate()
                    ->first();

                // Interrompe a autenticacao caso o usuario
                // tenha sido removido ou sua senha alterada
                // depois da verificacao inicial.
                if (
                    !$usuarioBloqueado
                    || $usuarioBloqueado->password !== $hashOriginal
                ) {

                    $credenciaisRejeitadas = true;

                    throw ValidationException::withMessages([
                        'email' => [
                            'E-mail ou senha incorretos.',
                        ],
                    ]);
                }

                // Atualiza o hash somente quando necessario.
                if ($novoHash !== null) {

                    // Preserva a atualizacao condicional
                    // como uma camada adicional de protecao.
                    $registrosAtualizados = User::query()
                        ->whereKey($usuarioBloqueado->id)
                        ->where('password', $hashOriginal)
                        ->update([
                            'password' => $novoHash,
                        ]);

                    if ($registrosAtualizados !== 1) {

                        $credenciaisRejeitadas = true;

                        throw ValidationException::withMessages([
                            'email' => [
                                'E-mail ou senha incorretos.',
                            ],
                        ]);
                    }

                    // Atualiza os dados do model em memoria.
                    $usuarioBloqueado->refresh();
                }

                // Conclui a autenticacao utilizando os dados
                // atualizados do usuario e mantendo o bloqueio
                // ate o encerramento da transacao.
                return $this->responderAutenticacao(
                    $request,
                    $usuarioBloqueado,
                    $expiracao
                );
            });
        } catch (ValidationException $exception) {
            // Registra a rejeicao somente depois do rollback da transacao.
            if ($credenciaisRejeitadas) {
                $this->auditoria->registrarLoginInvalido($request->hasSession());
            }

            throw $exception;
        }

        // Registra o sucesso somente apos o retorno da transacao.
        $this->auditoria->registrarLogin(
            (int) $user->id,
            $expiracao === null
        );

        return $resposta;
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

            $usuarioId = (int) Auth::guard('web')->id();

            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            $this->auditoria->registrarLogout($usuarioId, true);

            return response()->json([
                'mensagem' => 'Logout realizado com sucesso.',
            ]);
        }

        // Encerra a autenticacao por Bearer Token.
        $user = $request->user();
        $usuarioId = (int) $user->id;

        $user->currentAccessToken()->delete();

        $this->auditoria->registrarLogout($usuarioId, false);

        return response()->json([
            'mensagem' => 'Logout realizado com sucesso.',
        ]);
    }
}