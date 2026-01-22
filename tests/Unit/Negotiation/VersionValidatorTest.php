<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\Negotiation;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Model\Message\ErrorCode;
use Sylius\UcpPlugin\Model\Ucp;
use Sylius\UcpPlugin\Negotiation\Exception\NegotiationFailedException;
use Sylius\UcpPlugin\Negotiation\VersionValidator;

final class VersionValidatorTest extends TestCase
{
    private VersionValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new VersionValidator();
    }

    public function testItPassesWhenVersionsMatch(): void
    {
        $business = new Ucp('2026-01-11');
        $platform = new Ucp('2026-01-11');

        $this->validator->validate($business, $platform);

        $this->addToAssertionCount(1); // No exception thrown
    }

    public function testItThrowsWhenVersionsMismatch(): void
    {
        $business = new Ucp('2026-01-11');
        $platform = new Ucp('2025-06-01');

        try {
            $this->validator->validate($business, $platform);
            $this->fail('Expected NegotiationFailedException');
        } catch (NegotiationFailedException $e) {
            $errors = $e->getErrors();
            $this->assertCount(1, $errors);
            $this->assertSame(ErrorCode::VERSION_UNSUPPORTED, $errors[0]->code);
            $this->assertStringContainsString('2025-06-01', $errors[0]->content);
        }
    }

    public function testItReturnsProperErrorResponseArray(): void
    {
        $business = new Ucp('2026-01-11');
        $platform = new Ucp('2025-06-01');

        try {
            $this->validator->validate($business, $platform);
        } catch (NegotiationFailedException $e) {
            $response = $e->toArray();

            $this->assertSame('requires_escalation', $response['status']);
            $this->assertCount(1, $response['messages']);
            $this->assertSame('error', $response['messages'][0]['type']);
            $this->assertSame('version_unsupported', $response['messages'][0]['code']);
            $this->assertSame('requires_buyer_input', $response['messages'][0]['severity']);
        }
    }
}
