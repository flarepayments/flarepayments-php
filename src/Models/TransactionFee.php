<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class TransactionFee extends Modelo
{
    public const CAMPOS = [
        ['amount', 'amount', 'int', null, true, false],
        ['amount_cents', 'amountCents', 'int', null, true, false],
        ['amount_label', 'amountLabel', 'str', null, true, false],
        ['net_amount', 'netAmount', 'int', null, true, false],
        ['net_amount_cents', 'netAmountCents', 'int', null, true, false],
        ['net_amount_label', 'netAmountLabel', 'str', null, true, false],
    ];

    public function __construct(
        /** Taxa. Em centavos. */
        public readonly int $amount,
        /** Igual a `amount`. Em centavos. */
        public readonly int $amountCents,
        /** Taxa. Texto formatado para exibição, não use em cálculo. */
        public readonly string $amountLabel,
        /** Valor líquido. Em centavos. */
        public readonly int $netAmount,
        /** Igual a `net_amount`. Em centavos. */
        public readonly int $netAmountCents,
        /** Valor líquido. Texto formatado para exibição, não use em cálculo. */
        public readonly string $netAmountLabel,
    ) {
    }
}
