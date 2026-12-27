<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class TransactionPage extends Modelo
{
    public const CAMPOS = [
        ['object', 'object', 'str', null, true, false],
        ['data', 'data', '[]modelo', Transaction::class, true, false],
        ['has_more', 'hasMore', 'bool', null, true, false],
        ['total', 'total', 'int', null, true, false],
        ['url', 'url', 'str', null, true, false],
    ];

    public function __construct(
        public readonly string $object,
        /** @var list<Transaction> */
        public readonly array $data,
        public readonly bool $hasMore,
        /** Total encontrado com os filtros. */
        public readonly int $total,
        public readonly string $url,
    ) {
    }
}
