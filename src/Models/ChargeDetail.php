<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class ChargeDetail extends Modelo
{
    public const CAMPOS = [
        ['id', 'id', 'str', null, true, false],
        ['object', 'object', 'str', null, true, false],
        ['uuid', 'uuid', 'str', null, true, false],
        ['amount', 'amount', 'int', null, true, false],
        ['amount_reais', 'amountReais', 'dec', null, true, false],
        ['currency', 'currency', 'str', null, true, false],
        ['status', 'status', 'str', null, true, false],
        ['payment_method', 'paymentMethod', 'str', null, true, false],
        ['description', 'description', 'str', null, true, false],
        ['pix_qr_code', 'pixQrCode', 'str', null, true, false],
        ['pix_copy_paste', 'pixCopyPaste', 'str', null, true, false],
        ['payment_link', 'paymentLink', 'str', null, true, false],
        ['boleto_url', 'boletoUrl', 'str', null, true, false],
        ['boleto_pdf_available', 'boletoPdfAvailable', 'bool', null, true, false],
        ['barcode', 'barcode', 'str', null, true, false],
        ['external_charge_id', 'externalChargeId', 'str', null, true, false],
        ['customer', 'customer', 'modelo', Customer::class, true, false],
        ['created_at', 'createdAt', 'str', null, true, false],
        ['expires_at', 'expiresAt', 'str', null, true, true],
        ['paid_at', 'paidAt', 'str', null, true, true],
        ['success', 'success', 'bool', null, true, false],
        ['idempotency_hit', 'idempotencyHit', 'bool', null, true, false],
        ['transaction_id', 'transactionId', 'str', null, true, false],
        ['amount_cents', 'amountCents', 'int', null, true, false],
        ['feeCents', 'feeCents', 'int', null, false, true],
        ['netCents', 'netCents', 'int', null, false, true],
    ];

    public function __construct(
        /** Identificador opaco. Nas consultas, use `uuid`. */
        public readonly string $id,
        public readonly string $object,
        /** Identificador da cobrança. */
        public readonly string $uuid,
        /** Valor da cobrança. Em centavos. */
        public readonly int $amount,
        /** Valor da cobrança. Em reais. */
        public readonly string $amountReais,
        public readonly string $currency,
        /** Status da cobrança. `paid` e `paid_pending_settlement` são pagamentos confirmados; no segundo, o valor ainda não foi liberado no saldo. A lista pode crescer: trate um valor desconhecido sem falhar. */
        public readonly string $status,
        /** Método de pagamento. A lista pode crescer: trate um valor desconhecido sem falhar. */
        public readonly string $paymentMethod,
        /** Descrição. */
        public readonly string $description,
        /** Endereço da imagem do QR Code, quando houver. Pode vir vazio. */
        public readonly string $pixQrCode,
        /** Pix copia e cola. No boleto, repete a linha digitável. */
        public readonly string $pixCopyPaste,
        /** Endereço de pagamento, quando houver. Pode vir vazio. */
        public readonly string $paymentLink,
        /** Endereço do boleto. No Pix, pode repetir `payment_link` ou vir vazio. */
        public readonly string $boletoUrl,
        /** `true` quando há PDF do boleto. */
        public readonly bool $boletoPdfAvailable,
        /** Linha digitável do boleto. Vazio no Pix. */
        public readonly string $barcode,
        /** Identificador na instituição de pagamento. Pode vir vazio. */
        public readonly string $externalChargeId,
        public readonly Customer $customer,
        /** Criação. */
        public readonly string $createdAt,
        /** Expiração, ou `null`. */
        public readonly ?string $expiresAt,
        /** Pagamento, ou `null`. */
        public readonly ?string $paidAt,
        public readonly bool $success,
        /** Campo antigo, sempre `false` nas consultas. */
        public readonly bool $idempotencyHit,
        /** Igual a `uuid`. */
        public readonly string $transactionId,
        /** Igual a `amount`. Em centavos. */
        public readonly int $amountCents,
        /** Taxa da cobrança. Só no Pix. Em centavos. */
        public readonly ?int $feeCents = null,
        /** Valor líquido. Só no Pix. Em centavos. */
        public readonly ?int $netCents = null,
    ) {
    }
}
