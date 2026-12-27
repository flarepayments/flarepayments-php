<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class Payout extends Modelo
{
    public const CAMPOS = [
        ['payoutId', 'payoutId', 'str', null, true, false],
        ['referenceId', 'referenceId', 'str', null, true, true],
        ['status', 'status', 'str', null, true, false],
        ['amountCents', 'amountCents', 'int', null, true, false],
        ['feeCents', 'feeCents', 'int', null, true, false],
        ['netCents', 'netCents', 'int', null, true, false],
        ['pixKey', 'pixKey', 'str', null, true, false],
        ['pixKeyType', 'pixKeyType', 'str', null, true, false],
        ['createdAt', 'createdAt', 'str', null, true, false],
    ];

    public function __construct(
        /** Identificador do saque. */
        public readonly string $payoutId,
        /** O valor enviado na criação. `null` em saque feito fora da API. */
        public readonly ?string $referenceId,
        /** Status do saque. A lista pode crescer: trate um valor desconhecido sem falhar. */
        public readonly string $status,
        /** Valor solicitado. Em centavos. */
        public readonly int $amountCents,
        /** Taxa. Em centavos. */
        public readonly int $feeCents,
        /** Valor enviado para a chave Pix. Em centavos. */
        public readonly int $netCents,
        /** Chave Pix de destino. */
        public readonly string $pixKey,
        /** Tipo da chave. */
        public readonly string $pixKeyType,
        /** Solicitação. */
        public readonly string $createdAt,
    ) {
    }
}
