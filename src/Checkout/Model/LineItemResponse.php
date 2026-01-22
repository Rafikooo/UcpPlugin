<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Model;

final readonly class LineItemResponse
{
    public function __construct(
        public string $id,
        public string $productId,
        public string $productName,
        public int $quantity,
        public int $unitPrice,
        public int $total,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'item' => [
                'id' => $this->productId,
                'name' => $this->productName,
            ],
            'quantity' => $this->quantity,
            'unit_price' => $this->unitPrice,
            'total' => $this->total,
        ];
    }
}
