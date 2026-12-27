<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** A cobranca ou o saque pode ter sido criado. Nao crie outro: repita com o mesmo referenceId ou consulte. */
final class UncertainResultError extends FlarePaymentsError
{
    public const TYPE = 'uncertain';
}
