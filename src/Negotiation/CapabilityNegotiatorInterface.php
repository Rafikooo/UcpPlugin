<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation;

use Sylius\UcpPlugin\Model\Capability;
use Sylius\UcpPlugin\Model\Ucp;

interface CapabilityNegotiatorInterface
{
    /**
     * Execute the capability negotiation algorithm:
     * 1. Compute intersection of Business and Platform capabilities
     * 2. Prune orphaned extensions (where parent is not in intersection)
     *
     * @return array<Capability>
     */
    public function negotiate(Ucp $business, Ucp $platform): array;
}
