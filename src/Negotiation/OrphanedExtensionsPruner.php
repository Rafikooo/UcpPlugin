<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation;

use Sylius\UcpPlugin\Model\Capability;

final readonly class OrphanedExtensionsPruner implements OrphanedExtensionsPrunerInterface
{
    public function prune(array $capabilities): array
    {
        do {
            $beforeCount = count($capabilities);
            $names = array_map(static fn (Capability $c) => $c->name, $capabilities);

            $capabilities = array_filter(
                $capabilities,
                static fn (Capability $cap) => $cap->extends === null || in_array($cap->extends, $names, true),
            );
        } while (count($capabilities) < $beforeCount);

        return array_values($capabilities);
    }
}
