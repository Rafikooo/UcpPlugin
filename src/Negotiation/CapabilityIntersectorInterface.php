<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation;

use Sylius\UcpPlugin\Model\Capability;
use Sylius\UcpPlugin\Model\Ucp;

interface CapabilityIntersectorInterface
{
    /**
     * Compute intersection: find business capabilities that platform also supports.
     *
     * @return array<Capability>
     */
    public function intersect(Ucp $business, Ucp $platform): array;
}
