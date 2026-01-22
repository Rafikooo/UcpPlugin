<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Sylius\UcpPlugin\EventListener\ResolvePlatformProfileListener;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set('sylius_ucp.event_listener.resolve_platform_profile', ResolvePlatformProfileListener::class)
        ->args([
            service('sylius_ucp.discovery.platform.header_parser'),
            service('sylius_ucp.discovery.platform.profile_fetcher'),
        ])
        ->tag('kernel.event_listener', [
            'event' => 'kernel.request',
            'priority' => 16,
        ]);
};
