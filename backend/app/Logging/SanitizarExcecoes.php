<?php

namespace App\Logging;

use App\Http\Middleware\GerarRequestId;
use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Monolog\LogRecord;
use Throwable;

class SanitizarExcecoes
{
    private const OCULTO = '[REDACTED]';

    private const MAX_PROFUNDIDADE = 8;

    // Nomes normalizados: sem separadores e em minusculas.
    private const CAMPOS_SENSIVEIS = [
        'password', 'passwordconfirmation', 'currentpassword',
        'newpassword', 'oldpassword', 'passwordhash',
        'senha', 'confirmacaosenha', 'confirmarsenha',
        'senhaatual', 'novasenha', 'senhahash',
        'token', 'accesstoken', 'refreshtoken', 'remembertoken',
        'personalaccesstoken', 'authtoken', 'bearertoken',
        'idtoken', 'csrftoken', 'xcsrftoken', 'xsrftoken',
        'xxsrftoken', 'resettoken', 'passwordresettoken',
        'authorization', 'proxyauthorization', 'cookie',
        'cookies', 'setcookie', 'session', 'sessionid',
        'laravelsession', 'apikey', 'xapikey', 'appkey',
        'secret', 'clientsecret', 'privatekey', 'credentials',
        'dbpassword', 'databasepassword', 'dburl', 'databaseurl',
        'exception',
    ];

    public function __invoke(Logger $logger): void
    {
        // Monolog executa o processador inserido por ultimo primeiro.
        // Nos canais single e daily, isso antecede a interpolacao PSR-3.
        $logger->getLogger()->pushProcessor(
            fn (LogRecord $record): LogRecord => $this->sanitizar($record)
        );
    }

    private function sanitizar(LogRecord $record): LogRecord
    {
        $exception = $record->context['exception'] ?? null;
        $requestId = $this->requestIdAtual();

        // O identificador reservado vem somente da requisicao atual.
        $contexto = $record->context;
        $extra = $record->extra;
        unset($contexto['request_id'], $extra['request_id']);

        if ($requestId !== null) {
            $contexto['request_id'] = $requestId;
        }

        // Preserva a politica anterior para excecoes reportadas.
        if ($exception instanceof Throwable) {
            return $record->with(
                message: 'Excecao interna registrada.',
                context: [
                    'tipo' => $this->limparTexto(get_class($exception)),
                    'arquivo' => $this->limparTexto(basename($exception->getFile())),
                    'linha' => $exception->getLine(),
                ] + ($requestId !== null ? ['request_id' => $requestId] : []),
                extra: []
            );
        }

        return $record->with(
            message: $this->limparTexto($record->message),
            context: $this->sanitizarArray($contexto),
            extra: $this->sanitizarArray($extra)
        );
    }

    private function requestIdAtual(): ?string
    {
        if (! app()->bound('request')) {
            return null;
        }

        $request = app('request');

        if (! $request instanceof Request) {
            return null;
        }

        $id = $request->attributes->get(GerarRequestId::ATRIBUTO);

        if (! is_string($id) || preg_match(GerarRequestId::UUID_V4, $id) !== 1) {
            return null;
        }

        return $id;
    }

    private function sanitizarArray(array $dados, int $profundidade = 0): array
    {
        $resultado = [];

        foreach ($dados as $chave => $valor) {
            $chaveSegura = is_string($chave)
                ? $this->limparTexto($chave)
                : $chave;

            // Filtra antes de percorrer ou interpolar o valor.
            if (is_string($chave) && $this->campoSensivel($chave)) {
                $resultado[$chaveSegura] = self::OCULTO;

                continue;
            }

            if (is_array($valor)) {
                $resultado[$chaveSegura] = $profundidade >= self::MAX_PROFUNDIDADE
                    ? '[LIMITE DE PROFUNDIDADE]'
                    : $this->sanitizarArray($valor, $profundidade + 1);
            } elseif (is_string($valor)) {
                $resultado[$chaveSegura] = $this->limparTexto($valor);
            } elseif (is_scalar($valor) || $valor === null) {
                $resultado[$chaveSegura] = $valor;
            } else {
                // Nao serializa objetos, recursos ou outros tipos arbitrarios.
                $resultado[$chaveSegura] = '[VALOR OMITIDO]';
            }
        }

        return $resultado;
    }

    private function campoSensivel(string $chave): bool
    {
        $normalizada = preg_replace('/[^a-z0-9]/', '', strtolower($chave));

        return in_array($normalizada, self::CAMPOS_SENSIVEIS, true);
    }

    private function limparTexto(string $texto): string
    {
        // Neutraliza controles ASCII e separadores de linha Unicode.
        $texto = preg_replace('/[\x00-\x1F\x7F]/', ' ', $texto) ?? '';

        return str_replace(["\u{0085}", "\u{2028}", "\u{2029}"], ' ', $texto);
    }
}
