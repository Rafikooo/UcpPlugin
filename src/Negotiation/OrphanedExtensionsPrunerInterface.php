<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation;

use Sylius\UcpPlugin\Model\Capability;

interface OrphanedExtensionsPrunerInterface
{
    /**
     * Remove extensions whose parent capability is not in the set.
     * Handles transitive chains (A extends B extends C - if B is missing, C is also removed).
     *
     * @param array<Capability> $capabilities
     * @return array<Capability>
     */
    public function prune(array $capabilities): array;
}
