<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\Discovery\Platform;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Discovery\Platform\HeaderParser;
use Symfony\Component\HttpFoundation\Request;

final class HeaderParserTest extends TestCase
{
    private HeaderParser $parser;

    protected function setUp(): void
    {
        $this->parser = new HeaderParser();
    }

    public function testItParsesAllHeaders(): void
    {
        $request = Request::create('/ucp/checkout', 'POST');
        $request->headers->set('UCP-Agent', 'profile="https://agent.example/profile"');
        $request->headers->set('request-signature', 'sig123');
        $request->headers->set('idempotency-key', 'idem-456');
        $request->headers->set('request-id', 'req-789');

        $result = $this->parser->parse($request);

        $this->assertNotNull($result);
        $this->assertSame('https://agent.example/profile', $result->profileUrl);
        $this->assertSame('sig123', $result->requestSignature);
        $this->assertSame('idem-456', $result->idempotencyKey);
        $this->assertSame('req-789', $result->requestId);
    }

    public function testItParsesMinimalHeaders(): void
    {
        $request = Request::create('/ucp/checkout', 'POST');
        $request->headers->set('UCP-Agent', 'profile="https://agent.example/profile"');

        $result = $this->parser->parse($request);

        $this->assertNotNull($result);
        $this->assertSame('https://agent.example/profile', $result->profileUrl);
        $this->assertNull($result->requestSignature);
        $this->assertNull($result->idempotencyKey);
        $this->assertNull($result->requestId);
    }

    public function testItReturnsNullForMissingUcpAgentHeader(): void
    {
        $request = Request::create('/ucp/checkout', 'POST');

        $result = $this->parser->parse($request);

        $this->assertNull($result);
    }

    public function testItReturnsNullForMalformedUcpAgentHeader(): void
    {
        $request = Request::create('/ucp/checkout', 'POST');
        $request->headers->set('UCP-Agent', 'invalid-format');

        $result = $this->parser->parse($request);

        $this->assertNull($result);
    }

    public function testItParsesProfileUrlWithSpacesAroundEquals(): void
    {
        $request = Request::create('/ucp/checkout', 'POST');
        $request->headers->set('UCP-Agent', 'profile = "https://agent.example/profile"');

        $result = $this->parser->parse($request);

        $this->assertNotNull($result);
        $this->assertSame('https://agent.example/profile', $result->profileUrl);
    }
}
