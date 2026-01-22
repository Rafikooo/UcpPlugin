<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation;

use Sylius\UcpPlugin\Model\Capability;
use Sylius\UcpPlugin\Model\Ucp;

final readonly class CapabilityIntersector implements CapabilityIntersectorInterface
{
    public function intersect(Ucp $business, Ucp $platform): array
    {
        return array_values(array_filter(
            $business->capabilities,
            static fn (Capability $cap) => $platform->hasCapability($cap->name),
        ));
    }
}
