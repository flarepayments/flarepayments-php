<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Dados recusados (400, 413 ou 422). */
final class ValidationError extends FlarePaymentsError
{
    public const TYPE = 'validation';
}
