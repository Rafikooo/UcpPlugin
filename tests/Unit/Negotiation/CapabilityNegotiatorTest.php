<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\Negotiation;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Model\Capability;
use Sylius\UcpPlugin\Model\Ucp;
use Sylius\UcpPlugin\Negotiation\CapabilityIntersector;
use Sylius\UcpPlugin\Negotiation\CapabilityNegotiator;
use Sylius\UcpPlugin\Negotiation\OrphanedExtensionsPruner;

final class CapabilityNegotiatorTest extends TestCase
{
    private CapabilityNegotiator $negotiator;

    protected function setUp(): void
    {
        $this->negotiator = new CapabilityNegotiator(
            new CapabilityIntersector(),
            new OrphanedExtensionsPruner(),
        );
    }

    public function testPlaygroundScenario(): void
    {
        $business = new Ucp('2026-01-11', [], [
            new Capability('dev.ucp.shopping.checkout', '2026-01-11', 'https://ucp.dev/specs/checkout', 'https://ucp.dev/schemas/shopping/checkout.json'),
            new Capability('dev.ucp.shopping.order', '2026-01-11', 'https://ucp.dev/specs/order', 'https://ucp.dev/schemas/shopping/order.json'),
            new Capability('dev.ucp.shopping.fulfillment', '2026-01-11', 'https://ucp.dev/specs/fulfillment', 'https://ucp.dev/schemas/shopping/fulfillment.json', extends: 'dev.ucp.shopping.checkout'),
            new Capability('dev.ucp.shopping.discount', '2026-01-11', 'https://ucp.dev/specs/discount', 'https://ucp.dev/schemas/shopping/discount.json', extends: 'dev.ucp.shopping.checkout'),
            new Capability('dev.ucp.shopping.buyer_consent', '2026-01-11', 'https://ucp.dev/specs/buyer_consent', 'https://ucp.dev/schemas/shopping/buyer_consent.json', extends: 'dev.ucp.shopping.checkout'),
            new Capability('dev.ucp.shopping.ap2_mandates', '2026-01-11', 'https://ucp.dev/specs/ap2_mandates', 'https://ucp.dev/schemas/shopping/ap2_mandates.json', extends: 'dev.ucp.shopping.checkout'),
        ]);

        $platform = new Ucp('2026-01-11', [], [
            new Capability('dev.ucp.shopping.checkout', '2026-01-11', 'https://ucp.dev/specs/checkout', 'https://ucp.dev/schemas/shopping/checkout.json'),
            new Capability('dev.ucp.shopping.order', '2026-01-11', 'https://ucp.dev/specs/order', 'https://ucp.dev/schemas/shopping/order.json'),
        ]);

        $result = $this->negotiator->negotiate($business, $platform);

        $this->assertCount(2, $result);
        $this->assertSame('dev.ucp.shopping.checkout', $result[0]->name);
        $this->assertSame('dev.ucp.shopping.order', $result[1]->name);
    }

    public function testItIncludesExtensionsWhenBothSidesSupport(): void
    {
        $business = new Ucp('2026-01-11', [], [
            new Capability('dev.ucp.shopping.checkout', '2026-01-11', 'spec', 'schema'),
            new Capability('dev.ucp.shopping.fulfillment', '2026-01-11', 'spec', 'schema', extends: 'dev.ucp.shopping.checkout'),
        ]);

        $platform = new Ucp('2026-01-11', [], [
            new Capability('dev.ucp.shopping.checkout', '2026-01-11', 'spec', 'schema'),
            new Capability('dev.ucp.shopping.fulfillment', '2026-01-11', 'spec', 'schema', extends: 'dev.ucp.shopping.checkout'),
        ]);

        $result = $this->negotiator->negotiate($business, $platform);

        $this->assertCount(2, $result);
        $this->assertSame('dev.ucp.shopping.checkout', $result[0]->name);
        $this->assertSame('dev.ucp.shopping.fulfillment', $result[1]->name);
    }

    public function testItPrunesOrphanedExtensions(): void
    {
        $business = new Ucp('2026-01-11', [], [
            new Capability('dev.ucp.shopping.checkout', '2026-01-11', 'spec', 'schema'),
            new Capability('dev.ucp.shopping.fulfillment', '2026-01-11', 'spec', 'schema', extends: 'dev.ucp.shopping.checkout'),
        ]);

        $platform = new Ucp('2026-01-11', [], [
            new Capability('dev.ucp.shopping.checkout', '2026-01-11', 'spec', 'schema'),
        ]);

        $result = $this->negotiator->negotiate($business, $platform);

        $this->assertCount(1, $result);
        $this->assertSame('dev.ucp.shopping.checkout', $result[0]->name);
    }

    public function testItPrunesTransitiveOrphanedExtensions(): void
    {
        $business = new Ucp('2026-01-11', [], [
            new Capability('base', '2026-01-11', 'spec', 'schema'),
            new Capability('extension_level_1', '2026-01-11', 'spec', 'schema', extends: 'base'),
            new Capability('extension_level_2', '2026-01-11', 'spec', 'schema', extends: 'extension_level_1'),
        ]);

        $platform = new Ucp('2026-01-11', [], [
            new Capability('base', '2026-01-11', 'spec', 'schema'),
            new Capability('extension_level_2', '2026-01-11', 'spec', 'schema', extends: 'extension_level_1'),
        ]);

        $result = $this->negotiator->negotiate($business, $platform);

        $this->assertCount(1, $result);
        $this->assertSame('base', $result[0]->name);
    }
}
