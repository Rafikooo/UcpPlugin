<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Transformer;

use Sylius\UcpPlugin\Discovery\Business\ProfileProviderInterface;

final readonly class SyliusToUcpTransformer implements SyliusToUcpTransformerInterface
{
    private const UCP_VERSION = '2026-01-11';

    public function __construct(
        private ProfileProviderInterface $profileProvider,
    ) {
    }

    public function transform(array $syliusOrder): array
    {
        $profile = $this->profileProvider->getProfile();

        return [
            'ucp' => [
                'version' => self::UCP_VERSION,
                'capabilities' => array_map(
                    static fn ($cap) => $cap->toArray(),
                    $profile->ucp->capabilities,
                ),
            ],
            'id' => $syliusOrder['tokenValue'],
            'status' => $this->mapStatus($syliusOrder['state'] ?? 'cart'),
            'currency' => $syliusOrder['currencyCode'] ?? 'USD',
            'line_items' => $this->transformLineItems($syliusOrder['items'] ?? []),
            'totals' => [
                'subtotal' => $syliusOrder['itemsTotal'] ?? 0,
                'discount' => $syliusOrder['orderPromotionTotal'] ?? 0,
                'fulfillment' => $syliusOrder['shippingTotal'] ?? 0,
                'tax' => $syliusOrder['taxTotal'] ?? 0,
                'total' => $syliusOrder['total'] ?? 0,
            ],
            'links' => [
                'privacy_policy' => 'https://example.com/privacy',
                'terms_of_service' => 'https://example.com/terms',
            ],
            'payment' => [
                'handlers' => [],
                'instruments' => [],
            ],
        ];
    }

    private function mapStatus(string $syliusState): string
    {
        return match ($syliusState) {
            'cart' => 'incomplete',
            'new', 'fulfilled' => 'completed',
            'cancelled' => 'canceled',
            default => 'incomplete',
        };
    }

    private function transformLineItems(array $items): array
    {
        return array_map(
            static fn (array $item) => [
                'id' => (string) ($item['id'] ?? ''),
                'item' => [
                    'id' => $item['variant'] ?? '',
                    'name' => $item['productName'] ?? '',
                ],
                'quantity' => $item['quantity'] ?? 1,
                'unit_price' => $item['unitPrice'] ?? 0,
                'total' => $item['total'] ?? 0,
            ],
            $items,
        );
    }
}
