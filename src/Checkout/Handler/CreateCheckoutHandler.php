<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Handler;

use Sylius\Bundle\ApiBundle\Command\Cart\AddItemToCart;
use Sylius\Bundle\ApiBundle\Command\Cart\PickupCart;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Model\OrderItemInterface;
use Sylius\UcpPlugin\Checkout\Model\CheckoutResponse;
use Sylius\UcpPlugin\Checkout\Model\CheckoutStatus;
use Sylius\UcpPlugin\Checkout\Model\CheckoutTotals;
use Sylius\UcpPlugin\Checkout\Model\CreateCheckoutRequest;
use Sylius\UcpPlugin\Checkout\Model\LineItemResponse;
use Sylius\UcpPlugin\Discovery\Business\ProfileProviderInterface;
use Sylius\UcpPlugin\Model\Profile;
use Sylius\UcpPlugin\Model\Ucp;
use Sylius\UcpPlugin\Negotiation\CapabilityNegotiatorInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

final readonly class CreateCheckoutHandler implements CreateCheckoutHandlerInterface
{
    public function __construct(
        private MessageBusInterface $commandBus,
        private ProfileProviderInterface $businessProfileProvider,
        private CapabilityNegotiatorInterface $capabilityNegotiator,
        private string $defaultChannelCode,
        private string $defaultLocaleCode,
    ) {
    }

    public function handle(CreateCheckoutRequest $request, Profile $platformProfile): CheckoutResponse
    {
        $businessProfile = $this->businessProfileProvider->getProfile();

        $negotiatedCapabilities = $this->capabilityNegotiator->negotiate(
            $businessProfile->ucp,
            $platformProfile->ucp,
        );

        $order = $this->createCart($request);
        $order = $this->addLineItems($order, $request);

        return $this->buildResponse($order, $businessProfile->ucp, $negotiatedCapabilities);
    }

    private function createCart(CreateCheckoutRequest $request): OrderInterface
    {
        $command = new PickupCart(
            channelCode: $this->defaultChannelCode,
            localeCode: $this->defaultLocaleCode,
            email: $request->buyer?->email,
        );

        $envelope = $this->commandBus->dispatch($command);
        $handledStamp = $envelope->last(HandledStamp::class);

        return $handledStamp->getResult();
    }

    private function addLineItems(OrderInterface $order, CreateCheckoutRequest $request): OrderInterface
    {
        foreach ($request->lineItems as $lineItem) {
            $command = new AddItemToCart(
                orderTokenValue: $order->getTokenValue(),
                productVariantCode: $lineItem->productId,
                quantity: $lineItem->quantity,
            );

            $envelope = $this->commandBus->dispatch($command);
            $handledStamp = $envelope->last(HandledStamp::class);
            $order = $handledStamp->getResult();
        }

        return $order;
    }

    private function buildResponse(OrderInterface $order, Ucp $businessUcp, array $negotiatedCapabilities): CheckoutResponse
    {
        $lineItems = [];
        /** @var OrderItemInterface $item */
        foreach ($order->getItems() as $item) {
            $lineItems[] = new LineItemResponse(
                id: (string) $item->getId(),
                productId: $item->getVariant()?->getCode() ?? '',
                productName: $item->getProductName() ?? '',
                quantity: $item->getQuantity(),
                unitPrice: $item->getUnitPrice(),
                total: $item->getTotal(),
            );
        }

        $responseUcp = new Ucp(
            version: $businessUcp->version,
            capabilities: $negotiatedCapabilities,
        );

        return new CheckoutResponse(
            ucp: $responseUcp,
            id: $order->getTokenValue(),
            status: CheckoutStatus::Incomplete,
            currency: $order->getCurrencyCode() ?? 'USD',
            lineItems: $lineItems,
            totals: new CheckoutTotals(
                subtotal: $order->getItemsTotal(),
                tax: $order->getTaxTotal(),
                total: $order->getTotal(),
                discount: $order->getOrderPromotionTotal(),
                fulfillment: $order->getShippingTotal(),
            ),
            links: [
                'privacy_policy' => 'https://example.com/privacy',
                'terms_of_service' => 'https://example.com/terms',
            ],
        );
    }
}
