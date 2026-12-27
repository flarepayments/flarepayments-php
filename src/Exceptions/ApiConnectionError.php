<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Falha de conexao em uma consulta. */
final class ApiConnectionError extends FlarePaymentsError
{
    public const TYPE = 'connection';
}
