<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Models;

use FlarePayments\Internal\Modelo;

final class Customer extends Modelo
{
    public const CAMPOS = [
        ['name', 'name', 'str', null, true, false],
        ['email', 'email', 'str', null, true, false],
        ['document', 'document', 'str', null, true, false],
    ];

    public function __construct(
        /** Nome. Vazio quando não informado. */
        public readonly string $name,
        /** E-mail. Vazio quando não informado. */
        public readonly string $email,
        /** CPF ou CNPJ. Vazio quando não informado. */
        public readonly string $document,
    ) {
    }
}
