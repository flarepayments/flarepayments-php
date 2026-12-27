<?php

declare(strict_types=1);

namespace FlarePayments;

use FlarePayments\Exceptions\InvalidArgumentError;
use FlarePayments\Exceptions\InvalidResponseError;
use FlarePayments\Exceptions\SignatureVerificationError;
use FlarePayments\Internal\RespostaInvalida;

final class Webhooks
{
    private const CONHECIDOS = ['transaction.paid', 'withdrawal.completed', 'withdrawal.failed'];

    /**
     * Confere a assinatura e devolve o evento.
     *
     * @param string $corpo   o corpo original: file_get_contents('php://input')
     * @param array  $headers getallheaders() ou $_SERVER
     */
    public static function verify(string $corpo, array $headers, #[\SensitiveParameter] string $secret, int $tolerancia = 300): WebhookEvent
    {
        if ($secret === '') {
            throw new InvalidArgumentError('O secret do webhook esta vazio');
        }
        $cab = [];
        foreach ($headers as $nome => $v) {
            $cab[preg_replace('/\Ahttp-/', '', str_replace('_', '-', strtolower((string) $nome)))] = $v;
        }
        $horario = $cab['x-flare-timestamp'] ?? null;
        $assinatura = $cab['x-flare-signature'] ?? null;
        if (!is_string($horario) || !preg_match('/\A[0-9]{1,12}\z/', $horario) || !is_string($assinatura)) {
            throw new SignatureVerificationError('Cabecalho de assinatura ausente ou invalido');
        }
        if (!hash_equals('sha256=' . hash_hmac('sha256', "$horario.$corpo", $secret), $assinatura)) {
            throw new SignatureVerificationError('A assinatura nao confere');
        }
        if (abs(time() - (int) $horario) > $tolerancia) {
            throw new SignatureVerificationError('O horario do webhook esta fora do limite');
        }
        try {
            $j = json_decode($corpo, false, 512, JSON_THROW_ON_ERROR);
            $campos = $j instanceof \stdClass ? [$j->event ?? null, $j->event_id ?? null, $j->created_at ?? null] : [null];
            if (count(array_filter($campos, is_string(...))) !== 3) {
                throw new RespostaInvalida('evento incompleto');
            }
            $dados = in_array($campos[0], self::CONHECIDOS, true) ? Models\WebhookData::ler($j->data ?? null) : null;
        } catch (\JsonException | RespostaInvalida $e) {
            throw new InvalidResponseError('Webhook invalido: ' . ($e instanceof RespostaInvalida ? $e->getMessage() : 'o corpo nao e JSON'));
        }
        return new WebhookEvent($campos[0], $campos[1], $campos[2], $dados, $corpo);
    }
}
