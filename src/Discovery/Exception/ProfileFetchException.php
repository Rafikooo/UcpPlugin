<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Exception;

final class ProfileFetchException extends \RuntimeException
{
    public static function networkError(string $url, string $reason): self
    {
        return new self(sprintf('Failed to fetch profile from "%s": %s', $url, $reason));
    }

    public static function invalidJson(string $url): self
    {
        return new self(sprintf('Profile at "%s" is not valid JSON', $url));
    }

    public static function invalidStructure(string $url, string $reason): self
    {
        return new self(sprintf('Profile at "%s" has invalid structure: %s', $url, $reason));
    }
}
