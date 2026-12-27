<?php

declare(strict_types=1);

namespace FlarePayments\Resources;

use FlarePayments\Internal\Entrada;
use FlarePayments\Internal\Http;
use FlarePayments\Models\Transaction;
use FlarePayments\Models\TransactionPage;

final class Transactions
{
    public function __construct(private readonly Http $http)
    {
    }

    /** Uma pagina. Aceita os filtros das cobrancas e type (charge ou withdrawal). */
    public function list(array $filtros = []): TransactionPage
    {
        return $this->http->pedir('GET', '/transactions', TransactionPage::ler(...), Entrada::filtros($filtros, true));
    }

    /**
     * Todas as paginas, buscadas conforme o uso.
     * @return \Generator<int, Transaction>
     */
    public function listAll(array $filtros = []): \Generator
    {
        return Entrada::todas($this->list(...), $filtros);
    }
}
