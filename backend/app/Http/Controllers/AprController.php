<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAprRequest;
use App\Http\Requests\UpdateAprRequest;
use App\Models\Apr;
use App\Services\AuditoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AprController extends Controller
{
    /**
     * Relacionamentos utilizados nas respostas da API.
     */
    private const RELACIONAMENTOS = [
        'cliente',
        'etapas',
        'executantes',
    ];

    /**
     * Campos principais permitidos na APR.
     */
    private const CAMPOS_APR = [
        'cliente_id',
        'local',
        'atividade',
        'responsavel_nome',
        'responsavel_crea',
        'data_emissao',
    ];

    public function __construct(private readonly AuditoriaService $auditoria)
    {
    }

    /**
     * Lista somente as APRs do usuario autenticado.
     */
    public function index(Request $request): JsonResponse
    {
        $aprs = $request->user()
            ->aprs()
            ->with(self::RELACIONAMENTOS)
            ->orderByDesc('id')
            ->get();

        return response()->json($aprs);
    }

    /**
     * Cria uma nova APR de forma atomica.
     */
    public function store(StoreAprRequest $request): JsonResponse
    {
        $dados = $request->validated();

        $apr = DB::transaction(function () use ($dados, $request) {

            $dadosApr = Arr::only(
                $dados,
                self::CAMPOS_APR
            );

            $dadosApr['responsavel_crea'] =
                $dadosApr['responsavel_crea'] ?? null;

            // Revalida e bloqueia o cliente dentro
            // da transacao, antes de criar a APR.
            $this->validarEBloquearCliente(
                $request,
                (int) $dadosApr['cliente_id']
            );

            // Associa a APR ao usuario autenticado.
            $apr = $request->user()
                ->aprs()
                ->create($dadosApr);

            // Um evento do model pode cancelar a criacao sem excecao.
            // Interrompe a transacao antes de gravar os dependentes.
            if (!$apr->exists) {
                abort(500);
            }

            $this->criarEtapas(
                $apr,
                $dados['etapas']
            );

            $this->criarExecutantes(
                $apr,
                $dados['executantes']
            );

            // Carrega os relacionamentos antes do commit.
            return $apr->load(self::RELACIONAMENTOS);
        });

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

        $apr = $this->buscarApr($request, $id);

        return response()->json(
            $apr->load(self::RELACIONAMENTOS)
        );
    }

    /**
     * Atualiza uma APR de forma atomica.
     *
     * Utiliza bloqueio pessimista para coordenar
     * operacoes concorrentes e controle de versao
     * para impedir sobrescritas desatualizadas.
     */
    public function update(
        UpdateAprRequest $request,
        string $id
    ): JsonResponse {

        $dados = $request->validated();

        $apr = DB::transaction(function () use (
            $request,
            $id,
            $dados
        ) {

            // Busca e bloqueia a APR dentro da transacao.
            $apr = $this->buscarApr(
                $request,
                $id,
                bloquear: true
            );

            // Obtem a versao informada pelo cliente da API.
            $versaoInformada = (int) $dados['versao'];

            // Obtem a versao atual armazenada no banco.
            $versaoAtual = (int) $apr->versao;

            // Impede que uma edicao desatualizada
            // sobrescreva alteracoes mais recentes.
            if ($versaoInformada !== $versaoAtual) {

                abort(
                    409,
                    'A APR foi modificada. Atualize os dados antes de continuar.'
                );
            }

            // Impede ultrapassar o limite do INTEGER
            // utilizado pelo PostgreSQL.
            if ($versaoAtual >= 2147483647) {

                abort(
                    409,
                    'O limite de versionamento da APR foi atingido.'
                );
            }

            // Revalida e bloqueia o cliente informado.
            //
            // Preserva a protecao contra inconsistencias
            // implementada na etapa anterior.
            if (array_key_exists('cliente_id', $dados)) {

                $this->validarEBloquearCliente(
                    $request,
                    (int) $dados['cliente_id']
                );
            }

            // Preenche somente os campos autorizados.
            $apr->fill(
                Arr::only(
                    $dados,
                    self::CAMPOS_APR
                )
            );

            // A proxima versao e definida exclusivamente
            // pelo servidor, nunca pelo usuario.
            $apr->versao = $versaoAtual + 1;

            // Salva os campos principais e a nova versao.
            if (!$apr->save()) {
                abort(500);
            }

            // Substitui as etapas somente quando enviadas.
            if (isset($dados['etapas'])) {

                $apr->etapas()->delete();

                $this->criarEtapas(
                    $apr,
                    $dados['etapas']
                );
            }

            // Substitui os executantes somente quando enviados.
            if (isset($dados['executantes'])) {

                $apr->executantes()->delete();

                $this->criarExecutantes(
                    $apr,
                    $dados['executantes']
                );
            }

            // Carrega os dados antes de liberar o bloqueio.
            return $apr->load(self::RELACIONAMENTOS);
        });

        // Conflitos e rollbacks nao chegam a este ponto.
        $this->auditoria->registrarAtualizacaoApr(
            (int) $request->user()->getKey(),
            (int) $apr->getKey()
        );

        return response()->json($apr);
    }

    /**
     * Exclui uma APR de forma atomica,
     * coordenando atualizacoes e exclusoes concorrentes.
     */
    public function destroy(
        Request $request,
        string $id
    ): JsonResponse {

        $aprId = DB::transaction(function () use ($request, $id): int {

            // Bloqueia a APR antes da exclusao.
            $apr = $this->buscarApr(
                $request,
                $id,
                bloquear: true
            );

            // Preserva o identificador confirmado pelo banco.
            $aprId = (int) $apr->getKey();

            // O banco remove os dependentes em cascata.
            if ($apr->delete() !== true) {
                abort(500);
            }

            return $aprId;
        });

        // Registra a exclusao somente apos o retorno da transacao.
        $this->auditoria->registrarExclusaoApr(
            (int) $request->user()->getKey(),
            $aprId
        );

        return response()->json([
            'mensagem' => 'APR excluída com sucesso.',
        ]);
    }

    /**
     * Revalida a existencia e a propriedade do cliente.
     *
     * O bloqueio deve ser utilizado exclusivamente
     * dentro de uma transacao.
     *
     * Impede que o cliente seja excluido durante
     * a gravacao da APR no PostgreSQL.
     */
    private function validarEBloquearCliente(
        Request $request,
        int $clienteId
    ): void {

        // Restringe a consulta aos clientes
        // pertencentes ao usuario autenticado.
        $cliente = $request->user()
            ->clientes()
            ->whereKey($clienteId)
            ->lockForUpdate()
            ->first();

        // O cliente pode ter sido excluido depois
        // da validacao realizada pelo Form Request.
        //
        // Retorna uma resposta de validacao segura,
        // sem expor informacoes internas do banco.
        if ($cliente === null) {

            throw ValidationException::withMessages([
                'cliente_id' => [
                    'O cliente informado nao esta disponivel.',
                ],
            ]);
        }
    }

    /**
     * Localiza uma APR pertencente ao usuario autenticado.
     *
     * O bloqueio deve ser utilizado exclusivamente
     * dentro de uma transacao.
     */
    private function buscarApr(
        Request $request,
        string $id,
        bool $bloquear = false
    ): Apr {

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

            abort(404, 'APR nao encontrada.');
        }

        // Restringe a consulta ao usuario autenticado.
        $consulta = $request->user()->aprs();

        // Aplica o bloqueio somente quando necessario.
        if ($bloquear) {

            $consulta->lockForUpdate();
        }

        return $consulta->findOrFail($idValidado);
    }

    /**
     * Registra as etapas da APR.
     */
    private function criarEtapas(
        Apr $apr,
        array $etapas
    ): void {

        foreach ($etapas as $index => $etapa) {

            $etapaCriada = $apr->etapas()->create([
                'numero_etapa' =>
                    $etapa['numero_etapa'] ?? ($index + 1),

                'descricao' =>
                    $etapa['descricao'],

                'riscos_envolvidos' =>
                    $etapa['riscos_envolvidos'],

                'medidas_controle' =>
                    $etapa['medidas_controle'],
            ]);

            // Reverte inclusive a substituicao de etapas anteriores.
            if (!$etapaCriada->exists) {
                abort(500);
            }
        }
    }

    /**
     * Registra os executantes da APR.
     */
    private function criarExecutantes(
        Apr $apr,
        array $executantes
    ): void {

        foreach ($executantes as $executante) {

            $executanteCriado = $apr->executantes()->create([
                'nome' =>
                    $executante['nome'],

                'funcao' =>
                    $executante['funcao'],

                'matricula' =>
                    $executante['matricula'] ?? null,
            ]);

            // Reverte inclusive a substituicao de executantes anteriores.
            if (!$executanteCriado->exists) {
                abort(500);
            }
        }
    }
}