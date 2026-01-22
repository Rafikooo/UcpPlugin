<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Model;

final readonly class CheckoutTotals
{
    public function __construct(
        public int $subtotal,
        public int $tax,
        public int $total,
        public int $discount = 0,
        public int $fulfillment = 0,
    ) {
    }

    public function toArray(): array
    {
        return [
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'fulfillment' => $this->fulfillment,
            'tax' => $this->tax,
            'total' => $this->total,
        ];
    }
}
