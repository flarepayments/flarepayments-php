<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** O boleto existe e ainda esta em registro. Repita depois com o mesmo referenceId, nunca com outro. */
final class ProcessingError extends FlarePaymentsError
{
    public const TYPE = 'processing';
}
