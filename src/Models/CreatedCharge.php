<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class CreatedCharge extends Modelo
{
    public const CAMPOS = [
        ['success', 'success', 'bool', null, true, false],
        ['uuid', 'uuid', 'str', null, true, false],
        ['amount', 'amount', 'int', null, true, false],
        ['feeCents', 'feeCents', 'int', null, false, true],
        ['netCents', 'netCents', 'int', null, false, true],
        ['expires_at', 'expiresAt', 'str', null, true, true],
        ['pix_copy_paste', 'pixCopyPaste', 'str', null, false, true],
        ['referenceId', 'referenceId', 'str', null, false, true],
        ['boleto_url', 'boletoUrl', 'str', null, false, true],
        ['barcode', 'barcode', 'str', null, false, true],
    ];

    public function __construct(
        public readonly bool $success,
        /** Identificador da cobrança. */
        public readonly string $uuid,
        /** Valor da cobrança. Em centavos. */
        public readonly int $amount,
        /** Expiração, ou `null`. */
        public readonly ?string $expiresAt,
        /** Taxa da cobrança. Em centavos. Ausente no boleto. */
        public readonly ?int $feeCents = null,
        /** Valor líquido. Em centavos. Ausente no boleto. */
        public readonly ?int $netCents = null,
        /** Pix copia e cola. */
        public readonly ?string $pixCopyPaste = null,
        /** Presente só quando enviado no pedido. */
        public readonly ?string $referenceId = null,
        /** Endereço do boleto. */
        public readonly ?string $boletoUrl = null,
        /** Linha digitável. */
        public readonly ?string $barcode = null,
    ) {
    }
}
