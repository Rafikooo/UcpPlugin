<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Sylius\UcpPlugin\Discovery\Business\ProfileProvider;
use Sylius\UcpPlugin\Discovery\Business\ProfileProviderInterface;
use Sylius\UcpPlugin\Discovery\Controller\WellKnownController;
use Sylius\UcpPlugin\Discovery\Platform\HeaderParser;
use Sylius\UcpPlugin\Discovery\Platform\HeaderParserInterface;
use Sylius\UcpPlugin\Discovery\Platform\ProfileFetcher;
use Sylius\UcpPlugin\Discovery\Platform\ProfileFetcherInterface;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    // Business - our profile
    $services->set('sylius_ucp.discovery.business.profile_provider', ProfileProvider::class)
        ->args([
            service('router'),
        ]);

    $services->alias(ProfileProviderInterface::class, 'sylius_ucp.discovery.business.profile_provider');

    // Platform - their profile
    $services->set('sylius_ucp.discovery.platform.header_parser', HeaderParser::class);

    $services->alias(HeaderParserInterface::class, 'sylius_ucp.discovery.platform.header_parser');

    $services->set('sylius_ucp.discovery.platform.profile_fetcher', ProfileFetcher::class)
        ->args([
            service('http_client'),
            service('cache.app')->nullOnInvalid(),
        ]);

    $services->alias(ProfileFetcherInterface::class, 'sylius_ucp.discovery.platform.profile_fetcher');

    // Controller
    $services->set(WellKnownController::class)
        ->public()
        ->args([
            service('sylius_ucp.discovery.business.profile_provider'),
        ])
        ->tag('controller.service_arguments');
};
