<?php

namespace App\Services;

use App\Models\Apr;
use App\Models\User;
use App\Support\IdentificadorRota;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AprService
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

    /**
     * Lista somente as APRs do usuario autenticado.
     */
    public function listar(User $usuario): Collection
    {
        return $usuario->aprs()
            ->with(self::RELACIONAMENTOS)
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Consulta uma APR pertencente ao usuario.
     */
    public function consultar(User $usuario, string $id): Apr
    {
        return $this->buscarApr($usuario, $id)
            ->load(self::RELACIONAMENTOS);
    }

    /**
     * Cria uma nova APR de forma atomica.
     */
    public function criar(User $usuario, array $dados): Apr
    {
        return DB::transaction(function () use ($dados, $usuario) {

            $dadosApr = Arr::only(
                $dados,
                self::CAMPOS_APR
            );

            $dadosApr['responsavel_crea'] =
                $dadosApr['responsavel_crea'] ?? null;

            // Revalida e bloqueia o cliente dentro
            // da transacao, antes de criar a APR.
            $this->validarEBloquearCliente(
                $usuario,
                (int) $dadosApr['cliente_id']
            );

            // Associa a APR ao usuario autenticado.
            $apr = $this->criarAprComCodigo($usuario, $dadosApr);

            // Um evento do model pode cancelar a criacao sem excecao.
            // Interrompe a transacao antes de gravar os dependentes.
            if (! $apr->exists) {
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
    }

    /**
     * Repete somente a insercao da APR quando seu codigo colide.
     * A transacao interna cria um savepoint na transacao principal.
     */
    private function criarAprComCodigo(User $usuario, array $dados): Apr
    {
        for ($tentativa = 1; $tentativa <= 5; $tentativa++) {
            try {
                return DB::transaction(
                    fn () => $usuario->aprs()->create($dados)
                );
            } catch (UniqueConstraintViolationException $exception) {
                if ($tentativa === 5 || ! $this->houveColisaoDeCodigo($exception)) {
                    throw $exception;
                }
            }
        }

        throw new \LogicException('Limite de tentativas de codigo publico atingido.');
    }

    /**
     * Nao confunde outras restricoes de unicidade com o codigo publico.
     * Examina apenas a informacao fornecida pelo driver do banco.
     */
    private function houveColisaoDeCodigo(UniqueConstraintViolationException $exception): bool
    {
        $estado = (string) ($exception->errorInfo[0] ?? '');
        $mensagem = (string) ($exception->errorInfo[2] ?? '');

        return ($estado === '23505' && str_contains($mensagem, '"aprs_codigo_publico_unique"'))
            || ($estado === '23000' && trim($mensagem) === 'UNIQUE constraint failed: aprs.codigo_publico');
    }

    /**
     * Atualiza uma APR de forma atomica.
     *
     * Preserva os bloqueios e o controle de versao.
     */
    public function atualizar(User $usuario, string $id, array $dados): Apr
    {
        return DB::transaction(function () use (
            $usuario,
            $id,
            $dados
        ) {

            // Busca e bloqueia a APR dentro da transacao.
            $apr = $this->buscarApr(
                $usuario,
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
                    $usuario,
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
            if (! $apr->save()) {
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
    }

    /**
     * Exclui uma APR de forma atomica e retorna seu identificador.
     */
    public function excluir(User $usuario, string $id): int
    {
        return DB::transaction(function () use ($usuario, $id): int {

            // Bloqueia a APR antes da exclusao.
            $apr = $this->buscarApr(
                $usuario,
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
        User $usuario,
        int $clienteId
    ): void {

        // Restringe a consulta aos clientes
        // pertencentes ao usuario autenticado.
        $cliente = $usuario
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
        User $usuario,
        string $id,
        bool $bloquear = false
    ): Apr {

        $idValidado = IdentificadorRota::validarOuFalhar(
            $id,
            'APR nao encontrada.'
        );

        // Restringe a consulta ao usuario autenticado.
        $consulta = $usuario->aprs();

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
                'numero_etapa' => $etapa['numero_etapa'] ?? ($index + 1),

                'descricao' => $etapa['descricao'],

                'riscos_envolvidos' => $etapa['riscos_envolvidos'],

                'medidas_controle' => $etapa['medidas_controle'],
            ]);

            // Reverte inclusive a substituicao de etapas anteriores.
            if (! $etapaCriada->exists) {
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
                'nome' => $executante['nome'],

                'funcao' => $executante['funcao'],

                'matricula' => $executante['matricula'] ?? null,
            ]);

            // Reverte inclusive a substituicao de executantes anteriores.
            if (! $executanteCriado->exists) {
                abort(500);
            }
        }
    }
}
