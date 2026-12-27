<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class BalanceSummary extends Modelo
{
    public const CAMPOS = [
        ['available_balance', 'availableBalance', 'str', null, true, false],
        ['pending_balance', 'pendingBalance', 'str', null, true, false],
        ['total_earned', 'totalEarned', 'str', null, true, false],
        ['total_withdrawn', 'totalWithdrawn', 'str', null, true, false],
        ['currency', 'currency', 'str', null, true, false],
    ];

    public function __construct(
        /** Saldo disponível. Texto formatado para exibição, não use em cálculo. */
        public readonly string $availableBalance,
        /** Saldo pendente. Texto formatado para exibição, não use em cálculo. */
        public readonly string $pendingBalance,
        /** Total recebido. Texto formatado para exibição, não use em cálculo. */
        public readonly string $totalEarned,
        /** Total sacado. Texto formatado para exibição, não use em cálculo. */
        public readonly string $totalWithdrawn,
        public readonly string $currency,
    ) {
    }
}
