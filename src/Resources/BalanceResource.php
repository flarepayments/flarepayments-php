<?php

declare(strict_types=1);

namespace FlarePayments\Resources;

use FlarePayments\Internal\Http;
use FlarePayments\Models\Balance;

final class BalanceResource
{
    public function __construct(private readonly Http $http)
    {
    }

    /** `available` e `pending` em centavos. `summary` e so para exibicao. */
    public function get(): Balance
    {
        return $this->http->pedir('GET', '/balance', Balance::ler(...));
    }
}
