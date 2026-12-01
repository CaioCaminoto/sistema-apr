<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAprRequest;
use App\Http\Requests\UpdateAprRequest;
use App\Services\AprService;
use App\Services\AuditoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AprController extends Controller
{
    public function __construct(
        private readonly AuditoriaService $auditoria,
        private readonly AprService $aprs
    ) {}

    /**
     * Lista somente as APRs do usuario autenticado.
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $this->aprs->listar($request->user())
        );
    }

    /**
     * Cria uma nova APR de forma atomica.
     */
    public function store(StoreAprRequest $request): JsonResponse
    {
        $dados = $request->validated();

        $apr = $this->aprs->criar($request->user(), $dados);

        // Registra somente apos o retorno da transacao.
        $this->auditoria->registrarCriacaoApr(
            (int) $request->user()->getKey(),
            (int) $apr->getKey()
        );

        return response()->json($apr, 201);
    }

    /**
     * Consulta uma APR pertencente ao usuario.
     */
    public function show(
        Request $request,
        string $id
    ): JsonResponse {

        return response()->json(
            $this->aprs->consultar($request->user(), $id)
        );
    }

    /**
     * Atualiza uma APR de forma atomica.
     */
    public function update(
        UpdateAprRequest $request,
        string $id
    ): JsonResponse {

        $dados = $request->validated();

        $apr = $this->aprs->atualizar($request->user(), $id, $dados);

        // Conflitos e rollbacks nao chegam a este ponto.
        $this->auditoria->registrarAtualizacaoApr(
            (int) $request->user()->getKey(),
            (int) $apr->getKey()
        );

        return response()->json($apr);
    }

    /**
     * Exclui uma APR de forma atomica.
     */
    public function destroy(
        Request $request,
        string $id
    ): JsonResponse {

        $aprId = $this->aprs->excluir($request->user(), $id);

        // Registra a exclusao somente apos o retorno da transacao.
        $this->auditoria->registrarExclusaoApr(
            (int) $request->user()->getKey(),
            $aprId
        );

        return response()->json([
            'mensagem' => 'APR excluída com sucesso.',
        ]);
    }
}
