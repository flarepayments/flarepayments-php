<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Assinatura ou horario do webhook invalido. */
final class SignatureVerificationError extends FlarePaymentsError
{
    public const TYPE = 'signature';
}
