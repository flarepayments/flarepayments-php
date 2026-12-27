<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class BalanceAmount extends Modelo
{
    public const CAMPOS = [
        ['amount', 'amount', 'int', null, true, false],
        ['currency', 'currency', 'str', null, true, false],
    ];

    public function __construct(
        /** Saldo. Em centavos. */
        public readonly int $amount,
        public readonly string $currency,
    ) {
    }
}
