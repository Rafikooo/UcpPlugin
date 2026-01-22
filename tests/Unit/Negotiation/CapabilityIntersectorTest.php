<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\Negotiation;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Model\Capability;
use Sylius\UcpPlugin\Model\Ucp;
use Sylius\UcpPlugin\Negotiation\CapabilityIntersector;

final class CapabilityIntersectorTest extends TestCase
{
    private CapabilityIntersector $intersector;

    protected function setUp(): void
    {
        $this->intersector = new CapabilityIntersector();
    }

    public function testItIntersectsCommonCapabilities(): void
    {
        $business = new Ucp('2026-01-11', [], [
            new Capability('checkout', '2026-01-11', 'spec', 'schema'),
            new Capability('order', '2026-01-11', 'spec', 'schema'),
            new Capability('fulfillment', '2026-01-11', 'spec', 'schema'),
        ]);

        $platform = new Ucp('2026-01-11', [], [
            new Capability('checkout', '2026-01-11', 'spec', 'schema'),
            new Capability('order', '2026-01-11', 'spec', 'schema'),
        ]);

        $result = $this->intersector->intersect($business, $platform);

        $this->assertCount(2, $result);
        $this->assertSame('checkout', $result[0]->name);
        $this->assertSame('order', $result[1]->name);
    }

    public function testItReturnsEmptyWhenNoCommonCapabilities(): void
    {
        $business = new Ucp('2026-01-11', [], [
            new Capability('checkout', '2026-01-11', 'spec', 'schema'),
        ]);

        $platform = new Ucp('2026-01-11', [], [
            new Capability('order', '2026-01-11', 'spec', 'schema'),
        ]);

        $result = $this->intersector->intersect($business, $platform);

        $this->assertCount(0, $result);
    }

    public function testItHandlesEmptyCapabilities(): void
    {
        $empty = new Ucp('2026-01-11');
        $withCap = new Ucp('2026-01-11', [], [new Capability('a', 'v', 's', 's')]);

        $this->assertCount(0, $this->intersector->intersect($empty, $empty));
        $this->assertCount(0, $this->intersector->intersect($withCap, $empty));
        $this->assertCount(0, $this->intersector->intersect($empty, $withCap));
    }
}
