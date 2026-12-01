<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Throwable;

class AuditoriaService
{
    public function registrarCadastro(int $usuarioId, bool $sessao): void
    {
        $this->registrar('auth.register', 'sucesso', $usuarioId, $sessao);
    }

    public function registrarLogin(int $usuarioId, bool $sessao): void
    {
        $this->registrar('auth.login', 'sucesso', $usuarioId, $sessao);
    }

    public function registrarLoginInvalido(bool $sessao): void
    {
        // Nao diferencia contas existentes de inexistentes.
        $this->registrar('auth.login', 'credenciais_invalidas', null, $sessao);
    }

    public function registrarLogout(int $usuarioId, bool $sessao): void
    {
        $this->registrar('auth.logout', 'sucesso', $usuarioId, $sessao);
    }

    public function registrarCriacaoApr(int $usuarioId, int $aprId): void
    {
        $this->registrarOperacaoRecurso('apr.store', $usuarioId, $aprId);
    }

    public function registrarAtualizacaoApr(int $usuarioId, int $aprId): void
    {
        $this->registrarOperacaoRecurso('apr.update', $usuarioId, $aprId);
    }

    public function registrarExclusaoApr(int $usuarioId, int $aprId): void
    {
        $this->registrarOperacaoRecurso('apr.destroy', $usuarioId, $aprId);
    }

    public function registrarCriacaoCliente(int $usuarioId, int $clienteId): void
    {
        $this->registrarOperacaoRecurso('cliente.store', $usuarioId, $clienteId);
    }

    public function registrarAtualizacaoCliente(int $usuarioId, int $clienteId): void
    {
        $this->registrarOperacaoRecurso('cliente.update', $usuarioId, $clienteId);
    }

    public function registrarExclusaoCliente(int $usuarioId, int $clienteId): void
    {
        $this->registrarOperacaoRecurso('cliente.destroy', $usuarioId, $clienteId);
    }

    public function registrarCriacaoCatalogo(int $usuarioId, int $itemId): void
    {
        $this->registrarOperacaoRecurso('catalogo.store', $usuarioId, $itemId);
    }

    public function registrarAtualizacaoCatalogo(int $usuarioId, int $itemId): void
    {
        $this->registrarOperacaoRecurso('catalogo.update', $usuarioId, $itemId);
    }

    public function registrarExclusaoCatalogo(int $usuarioId, int $itemId): void
    {
        $this->registrarOperacaoRecurso('catalogo.destroy', $usuarioId, $itemId);
    }

    private function registrarOperacaoRecurso(
        string $evento,
        int $usuarioId,
        int $recursoId
    ): void {
        $this->gravar($evento, 'sucesso', [
            'resultado' => 'sucesso',
            'usuario_id' => $usuarioId,
            'recurso_id' => $recursoId,
        ]);
    }

    private function registrar(
        string $evento,
        string $resultado,
        ?int $usuarioId,
        bool $sessao
    ): void {
        $this->gravar($evento, $resultado, [
            'resultado' => $resultado,
            'usuario_id' => $usuarioId,
            'tipo_autenticacao' => $sessao ? 'session' : 'bearer',
        ]);
    }

    private function gravar(string $evento, string $resultado, array $contexto): void
    {
        // Somente valores definidos pelo servidor. O processador
        // SanitizarExcecoes adiciona o request_id da requisicao atual.
        try {
            Log::channel('auditoria')->log(
                $resultado === 'sucesso' ? 'info' : 'warning',
                $evento,
                $contexto
            );
        } catch (Throwable) {
            // Auditoria de melhor esforco: uma falha de escrita nao
            // altera o resultado da operacao ja concluida.
            // Nao usa o mesmo logger nem inclui a excecao original.
            try {
                error_log('APR: falha no registro de auditoria.');
            } catch (Throwable) {
                // O mecanismo de emergencia tambem pode falhar.
            }
        }
    }
}
