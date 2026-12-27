<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Falha da API em uma consulta (5xx). */
final class ServerError extends FlarePaymentsError
{
    public const TYPE = 'server';
}
