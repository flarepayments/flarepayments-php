<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Pedido recusado pela biblioteca, antes do envio. */
final class InvalidArgumentError extends FlarePaymentsError
{
    public const TYPE = 'invalid_argument';
}
