<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Binding\Mcp\Tool;

use PhpMcp\Server\Attributes\McpTool;
use Sylius\McpServerPlugin\Tool\Order\AddItem;
use Sylius\McpServerPlugin\Tool\Order\Create;
use Sylius\UcpPlugin\Checkout\Transformer\SyliusToUcpTransformerInterface;

#[McpTool(
    name: 'ucp_create_checkout',
    description: 'Create a UCP-compliant checkout session. Returns checkout with line items, totals, and status in UCP format.',
)]
final readonly class CreateCheckoutTool
{
    public function __construct(
        private Create $createOrder,
        private AddItem $addItem,
        private SyliusToUcpTransformerInterface $transformer,
    ) {
    }

    /**
     * @param array<array{item: array{id: string}, quantity: int}> $lineItems Items to add. Each needs `item.id` (variant IRI) and `quantity`.
     * @param string $currency ISO 4217 currency code (e.g., "USD", "EUR", "PLN").
     */
    public function __invoke(array $lineItems, string $currency = 'USD'): string
    {
        // 1. Create order using McpServerPlugin tool
        $orderJson = ($this->createOrder)();
        $order = json_decode($orderJson, true, 512, JSON_THROW_ON_ERROR);
        $tokenValue = $order['tokenValue'];

        // 2. Add items using McpServerPlugin tool
        foreach ($lineItems as $item) {
            $orderJson = ($this->addItem)(
                tokenValue: $tokenValue,
                productVariant: $item['item']['id'],
                quantity: $item['quantity'],
            );
        }

        // 3. Transform Sylius response to UCP format
        $order = json_decode($orderJson, true, 512, JSON_THROW_ON_ERROR);

        return json_encode(
            $this->transformer->transform($order),
            JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT,
        );
    }
}
