<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Model;

final readonly class CreateCheckoutRequest
{
    /**
     * @param array<LineItemRequest> $lineItems
     */
    public function __construct(
        public array $lineItems,
        public string $currency,
        public ?BuyerRequest $buyer = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $lineItems = array_map(
            static fn (array $item) => LineItemRequest::fromArray($item),
            $data['line_items'] ?? [],
        );

        return new self(
            lineItems: $lineItems,
            currency: $data['currency'],
            buyer: isset($data['buyer']) ? BuyerRequest::fromArray($data['buyer']) : null,
        );
    }
}
