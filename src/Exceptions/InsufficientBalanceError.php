<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Saldo disponivel insuficiente para o saque. */
final class InsufficientBalanceError extends FlarePaymentsError
{
    public const TYPE = 'insufficient_balance';
}
