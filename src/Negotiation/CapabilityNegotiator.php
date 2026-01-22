<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation;

use Sylius\UcpPlugin\Model\Ucp;

final readonly class CapabilityNegotiator implements CapabilityNegotiatorInterface
{
    public function __construct(
        private CapabilityIntersectorInterface $intersector,
        private OrphanedExtensionsPrunerInterface $pruner,
        private ?VersionValidatorInterface $versionValidator = null,
    ) {
    }

    public function negotiate(Ucp $business, Ucp $platform): array
    {
        $this->versionValidator?->validate($business, $platform);

        return $this->pruner->prune($this->intersector->intersect($business, $platform));
    }
}
