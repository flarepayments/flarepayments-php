<?php

declare(strict_types=1);

namespace FlarePayments\Resources;

use FlarePayments\Internal\Entrada;
use FlarePayments\Internal\Http;
use FlarePayments\Models\Payout;

final class Withdrawals
{
    public function __construct(private readonly Http $http)
    {
    }

    /** Solicita um saque via Pix. Valores em centavos. referenceId e obrigatorio. */
    public function create(array $dados): Payout
    {
        $corpo = Entrada::pedido('PayoutRequest', $dados);
        $referencia = Entrada::referencia($corpo['referenceId'] ?? null);
        return $this->http->pedir('POST', '/withdrawals', Payout::ler(...), corpo: $corpo, referencia: $referencia);
    }

    public function get(string $payoutId): Payout
    {
        return $this->http->pedir('GET', '/withdrawals/' . Entrada::id($payoutId), Payout::ler(...));
    }
}
