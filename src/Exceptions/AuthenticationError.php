<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Chave ausente, invalida ou revogada (401). */
final class AuthenticationError extends FlarePaymentsError
{
    public const TYPE = 'authentication';
}
