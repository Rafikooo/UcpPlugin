<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Sylius\McpServerPlugin\Tool\Order\AddItem;
use Sylius\McpServerPlugin\Tool\Order\Create;
use Sylius\UcpPlugin\Binding\Mcp\Tool\CreateCheckoutTool;
use Sylius\UcpPlugin\Binding\Rest\Controller\CheckoutController;
use Sylius\UcpPlugin\Checkout\Handler\CreateCheckoutHandler;
use Sylius\UcpPlugin\Checkout\Handler\CreateCheckoutHandlerInterface;
use Sylius\UcpPlugin\Checkout\Transformer\SyliusToUcpTransformer;
use Sylius\UcpPlugin\Checkout\Transformer\SyliusToUcpTransformerInterface;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    // Transformer: Sylius JSON → UCP JSON
    $services->set('sylius_ucp.checkout.transformer', SyliusToUcpTransformer::class)
        ->args([
            service('sylius_ucp.discovery.business.profile_provider'),
        ]);
    $services->alias(SyliusToUcpTransformerInterface::class, 'sylius_ucp.checkout.transformer');

    // Core handler (uses Sylius Commands directly)
    $services->set('sylius_ucp.checkout.handler.create_checkout', CreateCheckoutHandler::class)
        ->args([
            service('messenger.default_bus'),
            service('sylius_ucp.discovery.business.profile_provider'),
            service('sylius_ucp.negotiation.capability_negotiator'),
            '%sylius_ucp.default_channel_code%',
            '%sylius_ucp.default_locale_code%',
        ]);
    $services->alias(CreateCheckoutHandlerInterface::class, 'sylius_ucp.checkout.handler.create_checkout');

    // REST Binding (uses core handler)
    $services->set('sylius_ucp.binding.rest.controller.checkout', CheckoutController::class)
        ->args([
            service('sylius_ucp.checkout.handler.create_checkout'),
        ])
        ->tag('controller.service_arguments');

    // MCP Binding (wraps McpServerPlugin tools)
    $services->set('sylius_ucp.binding.mcp.tool.create_checkout', CreateCheckoutTool::class)
        ->args([
            service(Create::class),   // McpServerPlugin tool
            service(AddItem::class),  // McpServerPlugin tool
            service('sylius_ucp.checkout.transformer'),
        ]);
};
