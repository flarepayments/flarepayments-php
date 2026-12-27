<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Saque recusado pela instituicao de pagamento (502). */
final class RejectedError extends FlarePaymentsError
{
    public const TYPE = 'rejected';
}
