<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\Negotiation;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Model\Capability;
use Sylius\UcpPlugin\Negotiation\OrphanedExtensionsPruner;

final class OrphanedExtensionsPrunerTest extends TestCase
{
    private OrphanedExtensionsPruner $pruner;

    protected function setUp(): void
    {
        $this->pruner = new OrphanedExtensionsPruner();
    }

    public function testItKeepsCapabilitiesWithoutExtends(): void
    {
        $capabilities = [
            new Capability('checkout', '2026-01-11', 'spec', 'schema'),
            new Capability('order', '2026-01-11', 'spec', 'schema'),
        ];

        $result = $this->pruner->prune($capabilities);

        $this->assertCount(2, $result);
    }

    public function testItKeepsExtensionsWithParentPresent(): void
    {
        $capabilities = [
            new Capability('checkout', '2026-01-11', 'spec', 'schema'),
            new Capability('fulfillment', '2026-01-11', 'spec', 'schema', extends: 'checkout'),
        ];

        $result = $this->pruner->prune($capabilities);

        $this->assertCount(2, $result);
        $this->assertSame('checkout', $result[0]->name);
        $this->assertSame('fulfillment', $result[1]->name);
    }

    public function testItPrunesOrphanedExtensions(): void
    {
        $capabilities = [
            new Capability('checkout', '2026-01-11', 'spec', 'schema'),
            new Capability('fulfillment', '2026-01-11', 'spec', 'schema', extends: 'missing_parent'),
        ];

        $result = $this->pruner->prune($capabilities);

        $this->assertCount(1, $result);
        $this->assertSame('checkout', $result[0]->name);
    }

    public function testItPrunesTransitiveOrphanedExtensions(): void
    {
        // Chain: base -> level_1 -> level_2
        // If level_1 is orphaned (missing parent), level_2 should also be pruned
        $capabilities = [
            new Capability('base', '2026-01-11', 'spec', 'schema'),
            new Capability('level_1', '2026-01-11', 'spec', 'schema', extends: 'missing'),
            new Capability('level_2', '2026-01-11', 'spec', 'schema', extends: 'level_1'),
        ];

        $result = $this->pruner->prune($capabilities);

        $this->assertCount(1, $result);
        $this->assertSame('base', $result[0]->name);
    }

    public function testItHandlesEmptyArray(): void
    {
        $result = $this->pruner->prune([]);

        $this->assertCount(0, $result);
    }
}
