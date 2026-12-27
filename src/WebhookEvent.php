<?php

declare(strict_types=1);

namespace FlarePayments;

final class WebhookEvent
{
    public function __construct(
        public readonly string $event,
        /** O mesmo evento pode chegar mais de uma vez. Guarde este valor. */
        public readonly string $eventId,
        public readonly string $createdAt,
        /** Valores em reais, como texto. Nulo em evento que esta versao nao conhece: use rawBody. */
        public readonly ?Models\WebhookData $data,
        public readonly string $rawBody,
    ) {
    }
}
