<?php

declare(strict_types=1);

namespace FlarePayments;

use FlarePayments\Internal\Http;

/** Cliente da API Flare Payments. Toda chamada e real: cobranca cria Pix ou boleto e saque movimenta saldo. */
final class FlarePayments
{
    public readonly Resources\Charges $charges;
    public readonly Resources\Withdrawals $withdrawals;
    public readonly Resources\BalanceResource $balance;
    public readonly Resources\Transactions $transactions;

    /** @param float $timeout segundos por tentativa */
    public function __construct(
        #[\SensitiveParameter] string $apiKey,
        string $baseUrl = 'https://api.flarepayments.com/v1',
        float $timeout = 60,
        int $maxRetries = 2,
    ) {
        $http = new Http($apiKey, $baseUrl, $timeout, max(0, $maxRetries));
        $this->charges = new Resources\Charges($http);
        $this->withdrawals = new Resources\Withdrawals($http);
        $this->balance = new Resources\BalanceResource($http);
        $this->transactions = new Resources\Transactions($http);
    }
}
