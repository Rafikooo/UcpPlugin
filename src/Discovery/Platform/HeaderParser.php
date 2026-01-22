<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Platform;

use Symfony\Component\HttpFoundation\Request;

final readonly class HeaderParser implements HeaderParserInterface
{
    private const HEADER_UCP_AGENT = 'UCP-Agent';
    private const HEADER_REQUEST_SIGNATURE = 'request-signature';
    private const HEADER_IDEMPOTENCY_KEY = 'idempotency-key';
    private const HEADER_REQUEST_ID = 'request-id';

    public function parse(Request $request): ?UcpRequestHeaders
    {
        $ucpAgent = $request->headers->get(self::HEADER_UCP_AGENT);
        if ($ucpAgent === null) {
            return null;
        }

        $profileUrl = $this->parseProfileUrl($ucpAgent);
        if ($profileUrl === null) {
            return null;
        }

        return new UcpRequestHeaders(
            profileUrl: $profileUrl,
            requestSignature: $request->headers->get(self::HEADER_REQUEST_SIGNATURE),
            idempotencyKey: $request->headers->get(self::HEADER_IDEMPOTENCY_KEY),
            requestId: $request->headers->get(self::HEADER_REQUEST_ID),
        );
    }

    private function parseProfileUrl(string $ucpAgent): ?string
    {
        // Expected format: profile="https://agent.example/profile"
        if (preg_match('/profile\s*=\s*"([^"]+)"/', $ucpAgent, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
