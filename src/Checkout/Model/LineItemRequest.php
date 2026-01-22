<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Model;

final readonly class LineItemRequest
{
    public function __construct(
        public string $productId,
        public int $quantity,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            productId: $data['item']['id'],
            quantity: $data['quantity'],
        );
    }
}
