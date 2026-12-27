<?php

// Gerado por gerador/gerar.py a partir do contrato. Nao edite.

declare(strict_types=1);

namespace FlarePayments\Internal;

/** @internal */
final class Pedidos
{
    /** nome na biblioteca => [nome na API, tipo ou modelo] */
    public const CAMPOS = [
        'CustomerInput' => [
            'name' => ['name', 'str'],
            'email' => ['email', 'str'],
            'document' => ['document', 'str'],
            'phone' => ['phone', 'str'],
        ],
        'BillingAddress' => [
            'zip' => ['zip', 'str'],
            'state' => ['state', 'str'],
            'city' => ['city', 'str'],
            'street' => ['street', 'str'],
            'neighborhood' => ['neighborhood', 'str'],
            'number' => ['number', 'str'],
            'complement' => ['complement', 'str'],
        ],
        'ChargeRequest' => [
            'amount' => ['amount', 'int'],
            'paymentMethod' => ['payment_method', 'str'],
            'description' => ['description', 'str'],
            'referenceId' => ['referenceId', 'str'],
            'customer' => ['customer', 'CustomerInput'],
            'metadata' => ['metadata', 'map'],
            'billingAddress' => ['billing_address', 'BillingAddress'],
        ],
        'PayoutRequest' => [
            'referenceId' => ['referenceId', 'str'],
            'amountCents' => ['amountCents', 'int'],
            'pixKey' => ['pixKey', 'str'],
            'pixKeyType' => ['pixKeyType', 'str'],
        ],
    ];
}
