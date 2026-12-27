<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** A resposta nao segue o contrato da API. */
final class InvalidResponseError extends FlarePaymentsError
{
    public const TYPE = 'invalid_response';
}
