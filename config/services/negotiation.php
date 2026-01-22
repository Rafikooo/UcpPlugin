<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Sylius\UcpPlugin\Negotiation\CapabilityIntersector;
use Sylius\UcpPlugin\Negotiation\CapabilityIntersectorInterface;
use Sylius\UcpPlugin\Negotiation\CapabilityNegotiator;
use Sylius\UcpPlugin\Negotiation\CapabilityNegotiatorInterface;
use Sylius\UcpPlugin\Negotiation\OrphanedExtensionsPruner;
use Sylius\UcpPlugin\Negotiation\OrphanedExtensionsPrunerInterface;
use Sylius\UcpPlugin\Negotiation\VersionValidator;
use Sylius\UcpPlugin\Negotiation\VersionValidatorInterface;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set('sylius_ucp.negotiation.capability_intersector', CapabilityIntersector::class);
    $services->alias(CapabilityIntersectorInterface::class, 'sylius_ucp.negotiation.capability_intersector');

    $services->set('sylius_ucp.negotiation.orphaned_extensions_pruner', OrphanedExtensionsPruner::class);
    $services->alias(OrphanedExtensionsPrunerInterface::class, 'sylius_ucp.negotiation.orphaned_extensions_pruner');

    $services->set('sylius_ucp.negotiation.version_validator', VersionValidator::class);
    $services->alias(VersionValidatorInterface::class, 'sylius_ucp.negotiation.version_validator');

    $services->set('sylius_ucp.negotiation.capability_negotiator', CapabilityNegotiator::class)
        ->args([
            service('sylius_ucp.negotiation.capability_intersector'),
            service('sylius_ucp.negotiation.orphaned_extensions_pruner'),
            service('sylius_ucp.negotiation.version_validator'),
        ]);
    $services->alias(CapabilityNegotiatorInterface::class, 'sylius_ucp.negotiation.capability_negotiator');
};
