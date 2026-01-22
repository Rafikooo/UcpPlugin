<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Platform;

/**
 * UCP request headers sent by Platform.
 *
 * @see https://github.com/anthropics/ucp - sample client headers
 */
final readonly class UcpRequestHeaders
{
    public function __construct(
        public string $profileUrl,
        public ?string $requestSignature = null,
        public ?string $idempotencyKey = null,
        public ?string $requestId = null,
    ) {
    }
}
