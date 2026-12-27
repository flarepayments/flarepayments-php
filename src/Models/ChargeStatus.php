<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class ChargeStatus extends Modelo
{
    public const CAMPOS = [
        ['id', 'id', 'str', null, true, false],
        ['status', 'status', 'str', null, true, false],
        ['paid', 'paid', 'bool', null, true, false],
    ];

    public function __construct(
        /** Identificador opaco. Nas consultas, use o `uuid`. */
        public readonly string $id,
        /** Status da cobrança. `paid` e `paid_pending_settlement` são pagamentos confirmados; no segundo, o valor ainda não foi liberado no saldo. A lista pode crescer: trate um valor desconhecido sem falhar. */
        public readonly string $status,
        /** `true` quando o pagamento foi confirmado. */
        public readonly bool $paid,
    ) {
    }
}
