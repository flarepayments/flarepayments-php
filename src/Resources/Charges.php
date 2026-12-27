<?php

declare(strict_types=1);

namespace FlarePayments\Resources;

use FlarePayments\Exceptions\InvalidArgumentError;
use FlarePayments\Internal\Entrada;
use FlarePayments\Internal\Http;
use FlarePayments\Internal\RespostaInvalida;
use FlarePayments\Models\Charge;
use FlarePayments\Models\ChargeDetail;
use FlarePayments\Models\ChargePage;
use FlarePayments\Models\ChargeStatus;
use FlarePayments\Models\CreatedCharge;

final class Charges
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * Cria uma cobranca Pix ou boleto. Valores em centavos.
     * Grave o referenceId antes de chamar: com ele, repetir nao cobra duas vezes.
     */
    public function create(array $dados): CreatedCharge
    {
        $corpo = Entrada::pedido('ChargeRequest', $dados);
        $referencia = isset($corpo['referenceId']) ? Entrada::referencia($corpo['referenceId']) : null;
        $exigidos = match ($corpo['payment_method'] ?? null) {
            'pix' => ['feeCents', 'netCents', 'pixCopyPaste'],
            'boleto' => ['boletoUrl', 'barcode'],
            default => throw new InvalidArgumentError('paymentMethod precisa ser pix ou boleto'),
        };
        $ler = static function (mixed $j) use ($exigidos): CreatedCharge {
            $c = CreatedCharge::ler($j);
            if ($c->success !== true) {
                throw new RespostaInvalida('a API nao confirmou a criacao');
            }
            foreach ($exigidos as $campo) {
                $c->{$campo} ?? throw new RespostaInvalida("campo $campo ausente");
            }
            return $c;
        };
        return $this->http->pedir('POST', '/charges', $ler, corpo: $corpo, referencia: $referencia);
    }

    public function get(string $id): ChargeDetail
    {
        return $this->http->pedir('GET', '/charges/' . Entrada::id($id), ChargeDetail::ler(...));
    }

    /** Use `paid` para liberar o produto ou servico. */
    public function status(string $id): ChargeStatus
    {
        return $this->http->pedir('GET', '/charges/' . Entrada::id($id) . '/status', ChargeStatus::ler(...));
    }

    /** Uma pagina. Filtros: limit, startingAfter, createdGte, createdLte, paymentMethod e status. */
    public function list(array $filtros = []): ChargePage
    {
        return $this->http->pedir('GET', '/charges', ChargePage::ler(...), Entrada::filtros($filtros));
    }

    /**
     * Todas as paginas, buscadas conforme o uso.
     * @return \Generator<int, Charge>
     */
    public function listAll(array $filtros = []): \Generator
    {
        return Entrada::todas($this->list(...), $filtros);
    }
}
