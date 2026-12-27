<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class WebhookData extends Modelo
{
    public const CAMPOS = [
        ['transaction_id', 'transactionId', 'str', null, true, false],
        ['type', 'type', 'str', null, true, false],
        ['status', 'status', 'str', null, true, false],
        ['amount', 'amount', 'dec', null, true, false],
        ['fee_amount', 'feeAmount', 'dec', null, true, false],
        ['net_amount', 'netAmount', 'dec', null, true, false],
        ['currency', 'currency', 'str', null, true, false],
        ['created_at', 'createdAt', 'str', null, true, false],
        ['paid_at', 'paidAt', 'str', null, true, true],
        ['payoutId', 'payoutId', 'str', null, false, true],
        ['referenceId', 'referenceId', 'str', null, false, true],
    ];

    public function __construct(
        /** `uuid` da cobrança ou `payoutId` do saque. */
        public readonly string $transactionId,
        /** Tipo da transação. A lista pode crescer: trate um valor desconhecido sem falhar. */
        public readonly string $type,
        /** Status da transação. A lista pode crescer: trate um valor desconhecido sem falhar. */
        public readonly string $status,
        /** Valor bruto. Em reais. */
        public readonly string $amount,
        /** Taxa. Em reais. */
        public readonly string $feeAmount,
        /** Valor líquido. Em reais. */
        public readonly string $netAmount,
        public readonly string $currency,
        /** Criação da transação. */
        public readonly string $createdAt,
        /** Pagamento, ou `null`. */
        public readonly ?string $paidAt,
        /** Saque na Flare. Ausente em saque feito fora da API. */
        public readonly ?string $payoutId = null,
        /** O valor enviado na criação. Ausente em saque feito fora da API. */
        public readonly ?string $referenceId = null,
    ) {
    }
}
