<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use App\Services\AuditoriaService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function __construct(private readonly AuditoriaService $auditoria)
    {
    }

    /**
     * Lista somente os clientes do usuario autenticado.
     */
    public function index(Request $request): JsonResponse
    {
        $clientes = $request->user()
            ->clientes()
            ->orderBy('nome')
            ->get();

        return response()->json($clientes);
    }

    /**
     * Cadastra um novo cliente.
     */
    public function store(
        StoreClienteRequest $request
    ): JsonResponse {

        $dados = $request->validated();

        $cliente = $request->user()
            ->clientes()
            ->create($dados);

        // Nao registra sucesso se um evento do model cancelar a criacao.
        if (!$cliente->exists) {
            abort(500);
        }

        $this->auditoria->registrarCriacaoCliente(
            (int) $request->user()->getKey(),
            (int) $cliente->getKey()
        );

        return response()->json($cliente, 201);
    }

    /**
     * Consulta um cliente pertencente ao usuario.
     */
    public function show(
        Request $request,
        string $id
    ): JsonResponse {

        $cliente = $this->buscarCliente(
            $request,
            $id
        );

        return response()->json($cliente);
    }

    /**
     * Atualiza os dados de um cliente.
     */
    public function update(
        UpdateClienteRequest $request,
        string $id
    ): JsonResponse {

        $cliente = $this->buscarCliente(
            $request,
            $id
        );

        if (!$cliente->update($request->validated())) {
            abort(500);
        }

        $this->auditoria->registrarAtualizacaoCliente(
            (int) $request->user()->getKey(),
            (int) $cliente->getKey()
        );

        return response()->json($cliente);
    }

    /**
     * Exclui um cliente pertencente ao usuario.
     */
    public function destroy(
        Request $request,
        string $id
    ): JsonResponse {

        $cliente = $this->buscarCliente(
            $request,
            $id
        );

        // Impede a exclusao de clientes vinculados a APRs.
        if ($cliente->aprs()->exists()) {

            return $this->respostaClienteVinculado();
        }

        // Preserva a identificacao antes de excluir o recurso.
        $clienteId = (int) $cliente->getKey();

        try {

            if ($cliente->delete() !== true) {
                abort(500);
            }

        } catch (QueryException $exception) {

            // Protege contra vinculos criados
            // entre a verificacao e a exclusao.
            if ($this->violacaoChaveEstrangeira($exception)) {

                return $this->respostaClienteVinculado();
            }

            // Erros inesperados continuam sendo
            // tratados pelo mecanismo global do Laravel.
            throw $exception;
        }

        $this->auditoria->registrarExclusaoCliente(
            (int) $request->user()->getKey(),
            $clienteId
        );

        return response()->json([
            'mensagem' => 'Cliente excluído com sucesso.',
        ]);
    }

    /**
     * Localiza um cliente pertencente ao usuario autenticado.
     */
    private function buscarCliente(
        Request $request,
        string $id
    ): Cliente {

        $idValidado = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

        // Impede consultas com identificadores invalidos.
        if ($idValidado === false) {

            abort(404, 'Cliente nao encontrado.');
        }

        // Protege os clientes de outros usuarios.
        return $request->user()
            ->clientes()
            ->findOrFail($idValidado);
    }

    /**
     * Retorna uma resposta segura para clientes vinculados.
     */
    private function respostaClienteVinculado(): JsonResponse
    {
        $mensagem = 'Nao e possivel excluir este cliente, pois ele esta vinculado a uma ou mais APRs.';

        return response()->json([
            'message' => $mensagem,
            'mensagem' => $mensagem,
        ], 409);
    }

    /**
     * Identifica violacoes de integridade relacionadas
     * a chaves estrangeiras e restricoes de exclusao.
     */
    private function violacaoChaveEstrangeira(
        QueryException $exception
    ): bool {

        $sqlState = (string) (
            $exception->errorInfo[0] ?? ''
        );

        $codigo = (int) (
            $exception->errorInfo[1] ?? 0
        );

        $mensagem = (string) (
            $exception->errorInfo[2] ?? ''
        );

        // PostgreSQL:
        // 23503 = foreign_key_violation
        // 23001 = restrict_violation (PostgreSQL 18).
        if (in_array(
            $sqlState,
            ['23503', '23001'],
            true
        )) {
            return true;
        }

        // SQLite utilizado nos testes automatizados.
        if (
            $sqlState === '23000'
            && in_array($codigo, [19, 787], true)
            && str_contains(
                strtolower($mensagem),
                'foreign key constraint failed'
            )
        ) {
            return true;
        }

        return false;
    }
}