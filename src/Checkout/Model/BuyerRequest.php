<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Model;

final readonly class BuyerRequest
{
    public function __construct(
        public ?string $email = null,
        public ?string $name = null,
        public ?string $phone = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'] ?? null,
            name: $data['name'] ?? null,
            phone: $data['phone'] ?? null,
        );
    }
}
