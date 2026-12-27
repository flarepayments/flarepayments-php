<?php

declare(strict_types=1);

namespace FlarePayments\Exceptions;

/** Base de todos os erros da biblioteca. */
abstract class FlarePaymentsError extends \RuntimeException
{
    public const TYPE = 'error';

    public function __construct(
        string $message,
        /** Status HTTP, quando houve resposta. */
        public readonly ?int $status = null,
        /** Codigo devolvido pela API. A lista pode crescer. */
        public readonly ?string $errorCode = null,
        /** O referenceId do pedido, em cobranca e saque. */
        public readonly ?string $referenceId = null,
        /** Segundos pedidos pela API antes de repetir. */
        public readonly ?int $retryAfter = null,
    ) {
        parent::__construct($message);
    }
}
