<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** A conta ou a chave nao pode fazer isso (403). */
final class PermissionDeniedError extends FlarePaymentsError
{
    public const TYPE = 'permission';
}
