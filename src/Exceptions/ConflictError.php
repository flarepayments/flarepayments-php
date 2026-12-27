<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Conflito com outra operacao (409). */
final class ConflictError extends FlarePaymentsError
{
    public const TYPE = 'conflict';
}
