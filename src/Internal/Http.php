<?php

declare(strict_types=1);

namespace FlarePayments\Internal;

use FlarePayments\Exceptions as E;

/** @internal */
final class Http
{
    public const VERSAO = '0.1.0';
    private const REPETIVEIS = [429, 500, 502, 503, 504];
    private const INCERTO = 'Resultado incerto: a operacao pode ter sido concluida. Nao crie outra. '
        . 'Repita com o mesmo referenceId ou consulte antes.';

    /** A chave fica em uma funcao para nao aparecer em impressao do objeto. */
    private readonly \Closure $chave;
    private readonly string $base;

    public function __construct(
        #[\SensitiveParameter] string $chave,
        string $base,
        private readonly float $timeout,
        private readonly int $repeticoes,
    ) {
        if (!preg_match('/\A[\x21-\x7e]+\z/', $chave)) {
            throw new E\InvalidArgumentError('Chave de API vazia ou invalida');
        }
        $u = parse_url($base) ?: [];
        $local = ($u['scheme'] ?? '') === 'http' && in_array($u['host'] ?? '', ['localhost', '127.0.0.1'], true);
        if (!(($u['scheme'] ?? '') === 'https' || $local) || empty($u['host']) || isset($u['user']) || strpbrk($base, '?#') !== false) {
            throw new E\InvalidArgumentError('O endereco da API precisa usar https, sem consulta (?) nem fragmento (#)');
        }
        $this->base = rtrim($base, '/');
        $this->chave = static fn (): string => $chave;
    }

    public function __debugInfo(): array
    {
        return ['base' => $this->base];
    }

    public function __serialize(): array
    {
        throw new \LogicException('O cliente guarda a chave e nao pode ser serializado');
    }

    /** @return array{?int, string, ?int} status, corpo e Retry-After */
    private function enviar(string $metodo, string $url, ?string $corpo): array
    {
        $cabecalhos = [
            'Authorization: Bearer ' . ($this->chave)(), 'Accept: application/json',
            'User-Agent: flarepayments-sdk-php/' . self::VERSAO, 'Expect:',
        ];
        $espera = null;
        $opcoes = [
            CURLOPT_URL => $url, CURLOPT_CUSTOMREQUEST => $metodo, CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false,
            // Conexao nova a cada pedido: nada e reenviado por baixo.
            CURLOPT_FRESH_CONNECT => true, CURLOPT_FORBID_REUSE => true,
            // So HTTP/1.1: em HTTP/2, o curl reenvia o POST sozinho quando o servidor recusa o pedido.
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_TIMEOUT_MS => (int) ($this->timeout * 1000),
            CURLOPT_HEADERFUNCTION => static function ($_, string $linha) use (&$espera): int {
                if (preg_match('/\Aretry-after:\s*(\d{1,9})\s*\z/i', $linha, $m)) {
                    $espera = (int) $m[1];
                }
                return strlen($linha);
            },
        ];
        if ($corpo !== null) {
            $cabecalhos[] = 'Content-Type: application/json';
            $opcoes[CURLOPT_POSTFIELDS] = $corpo;
        }
        $c = curl_init();
        curl_setopt_array($c, $opcoes + [CURLOPT_HTTPHEADER => $cabecalhos]);
        $r = curl_exec($c);
        return is_string($r) ? [curl_getinfo($c, CURLINFO_RESPONSE_CODE), $r, $espera] : [null, '', null];
    }

    public function pedir(string $metodo, string $caminho, \Closure $ler, array $filtros = [], ?array $corpo = null, ?string $referencia = null): mixed
    {
        $url = $this->base . $caminho . ($filtros === [] ? '' : '?' . http_build_query($filtros));
        try {
            $bruto = $corpo === null ? null : json_encode($corpo, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        } catch (\JsonException) {
            throw new E\InvalidArgumentError('Os dados nao puderam ser convertidos em JSON');
        }
        $criacao = $bruto !== null;
        $incerto = false;
        for ($tentativa = 1; ; $tentativa++) {
            [$status, $texto, $espera] = $this->enviar($metodo, $url, $bruto);
            if ($status >= 200 && $status < 300) {
                try {
                    return $ler(json_decode($texto, false, 512, JSON_THROW_ON_ERROR));
                } catch (\JsonException | RespostaInvalida $e) {
                    if ($criacao) {
                        throw new E\UncertainResultError(self::INCERTO, $status, null, $referencia);
                    }
                    $motivo = $e instanceof RespostaInvalida ? $e->getMessage() : 'a resposta nao e JSON';
                    throw new E\InvalidResponseError("Resposta invalida: $motivo", $status);
                }
            }
            [$codigo, $mensagem] = self::lerErro($texto);
            $cobranca = $criacao && $caminho === '/charges';
            $recusado = $criacao && !$cobranca && $status === 502 && $codigo === 'provider_rejected';
            $semCodigo = $cobranca && $status === 409 && preg_match('/\A[\w.-]+\z/', $codigo ?? '') !== 1;
            if ($criacao && !$recusado && ($status === null || $status >= 500 || ($status >= 300 && $status < 400) || $semCodigo)) {
                $incerto = true;
            }
            $repete = ($status === null || in_array($status, self::REPETIVEIS, true)) && !$recusado;
            if ($repete && $tentativa <= $this->repeticoes && (!$criacao || $referencia !== null) && ($espera ?? 0) <= 60) {
                $segundos = $espera ?? min(8.0, 0.25 * 2 ** $tentativa) * (0.5 + mt_rand() / mt_getrandmax() / 2);
                usleep((int) ($segundos * 1_000_000));
                continue;
            }
            throw $this->erro($status, $codigo, $mensagem, $incerto, $recusado, $referencia, $espera);
        }
    }

    /** @return array{?string, ?string} codigo e mensagem, como vieram */
    private static function lerErro(#[\SensitiveParameter] string $texto): array
    {
        $j = json_decode($texto);
        $e = $j instanceof \stdClass ? ($j->error ?? null) : null;
        // O formato antigo traz o codigo em texto e a mensagem na raiz.
        [$codigo, $mensagem] = $e instanceof \stdClass ? [$e->code ?? null, $e->message ?? null] : [$e, $j->message ?? null];
        return [is_string($codigo) ? $codigo : null, is_string($mensagem) ? $mensagem : null];
    }

    private function erro(
        ?int $status, #[\SensitiveParameter] ?string $codigo, #[\SensitiveParameter] ?string $mensagem,
        bool $incerto, bool $recusado, ?string $referencia, ?int $espera,
    ): E\FlarePaymentsError {
        $limpo = fn (#[\SensitiveParameter] ?string $v): ?string => $v === null ? null : str_replace(($this->chave)(), '[chave]', $v);
        $classe = match (true) {
            $codigo === 'boleto_processing' => E\ProcessingError::class,
            $incerto || $codigo === 'charge_processing' => E\UncertainResultError::class,
            $recusado => E\RejectedError::class,
            $codigo === 'insufficient_balance' => E\InsufficientBalanceError::class,
            $status === null => E\ApiConnectionError::class,
            $status < 400 => E\InvalidResponseError::class,
            $status >= 500 => E\ServerError::class,
            $status === 401 => E\AuthenticationError::class,
            $status === 403 => E\PermissionDeniedError::class,
            $status === 404 => E\NotFoundError::class,
            $status === 409 => E\ConflictError::class,
            $status === 429 => E\RateLimitError::class,
            default => E\ValidationError::class,
        };
        $mensagem = match ($classe) {
            E\UncertainResultError::class => self::INCERTO,
            E\ApiConnectionError::class => 'Falha de conexao com a API',
            default => $limpo($mensagem) ?? "A API respondeu $status",
        };
        return new $classe($mensagem, $status, $limpo($codigo), $referencia, $espera);
    }
}
