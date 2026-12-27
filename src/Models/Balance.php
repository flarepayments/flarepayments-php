<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class Balance extends Modelo
{
    public const CAMPOS = [
        ['object', 'object', 'str', null, true, false],
        ['available', 'available', '[]modelo', BalanceAmount::class, true, false],
        ['pending', 'pending', '[]modelo', BalanceAmount::class, true, false],
        ['summary', 'summary', 'modelo', BalanceSummary::class, true, false],
        ['livemode', 'livemode', 'bool', null, true, false],
    ];

    public function __construct(
        public readonly string $object,
        /** @var list<BalanceAmount> Saldo disponível. */
        public readonly array $available,
        /** @var list<BalanceAmount> Saldo pendente. */
        public readonly array $pending,
        public readonly BalanceSummary $summary,
        public readonly bool $livemode,
    ) {
    }
}
