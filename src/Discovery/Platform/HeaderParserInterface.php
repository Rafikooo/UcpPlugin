<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Platform;

use Symfony\Component\HttpFoundation\Request;

interface HeaderParserInterface
{
    /**
     * Parse UCP headers from request.
     *
     * Returns null if UCP-Agent header is missing or invalid.
     */
    public function parse(Request $request): ?UcpRequestHeaders;
}
