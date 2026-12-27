<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class Transaction extends Modelo
{
    public const CAMPOS = [
        ['id', 'id', 'str', null, true, false],
        ['object', 'object', 'str', null, true, false],
        ['amount', 'amount', 'int', null, true, false],
        ['amount_cents', 'amountCents', 'int', null, true, false],
        ['amount_label', 'amountLabel', 'str', null, true, false],
        ['currency', 'currency', 'str', null, true, false],
        ['status', 'status', 'str', null, true, false],
        ['description', 'description', 'str', null, true, false],
        ['customer', 'customer', 'modelo', Customer::class, true, false],
        ['fee', 'fee', 'modelo', TransactionFee::class, true, false],
        ['payment_method', 'paymentMethod', 'str', null, true, false],
        ['pix_qr_code', 'pixQrCode', 'str', null, true, false],
        ['pix_copy_paste', 'pixCopyPaste', 'str', null, true, false],
        ['payment_link', 'paymentLink', 'str', null, true, false],
        ['external_charge_id', 'externalChargeId', 'str', null, true, false],
        ['created_at', 'createdAt', 'str', null, true, false],
        ['paid_at', 'paidAt', 'str', null, true, true],
        ['expires_at', 'expiresAt', 'str', null, true, true],
        ['livemode', 'livemode', 'bool', null, true, false],
    ];

    public function __construct(
        /** Identificador opaco, usado em `starting_after`. */
        public readonly string $id,
        /** Tipo. A lista pode crescer: trate um valor desconhecido sem falhar. */
        public readonly string $object,
        /** Valor. Em centavos. */
        public readonly int $amount,
        /** Igual a `amount`. Em centavos. */
        public readonly int $amountCents,
        /** Valor. Texto formatado para exibição, não use em cálculo. */
        public readonly string $amountLabel,
        public readonly string $currency,
        /** Status. `succeeded` é cobrança paga ou saque concluído. A lista pode crescer: trate um valor desconhecido sem falhar. */
        public readonly string $status,
        /** Descrição. */
        public readonly string $description,
        public readonly Customer $customer,
        public readonly TransactionFee $fee,
        /** Método da cobrança. Pode vir vazio. */
        public readonly string $paymentMethod,
        /** Pode vir vazio. */
        public readonly string $pixQrCode,
        /** Pode vir vazio. */
        public readonly string $pixCopyPaste,
        /** Pode vir vazio. */
        public readonly string $paymentLink,
        /** Pode vir vazio. */
        public readonly string $externalChargeId,
        /** Criação. */
        public readonly string $createdAt,
        /** Pagamento, ou `null`. */
        public readonly ?string $paidAt,
        /** Expiração, ou `null`. */
        public readonly ?string $expiresAt,
        public readonly bool $livemode,
    ) {
    }
}
