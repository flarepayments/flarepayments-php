<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class ChargePage extends Modelo
{
    public const CAMPOS = [
        ['object', 'object', 'str', null, true, false],
        ['data', 'data', '[]modelo', Charge::class, true, false],
        ['has_more', 'hasMore', 'bool', null, true, false],
        ['url', 'url', 'str', null, true, false],
    ];

    public function __construct(
        public readonly string $object,
        /** @var list<Charge> */
        public readonly array $data,
        public readonly bool $hasMore,
        public readonly string $url,
    ) {
    }
}
