<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Limite de requisicoes por minuto (429). O pedido nao foi processado. */
final class RateLimitError extends FlarePaymentsError
{
    public const TYPE = 'rate_limit';
}
