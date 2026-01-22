<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Platform;

use Sylius\UcpPlugin\Discovery\Exception\ProfileFetchException;
use Sylius\UcpPlugin\Model\Profile;

interface ProfileFetcherInterface
{
    /**
     * Fetch a UCP profile from a remote URL.
     *
     * Used to fetch Platform profiles from URLs provided in UCP-Agent header.
     *
     * @throws ProfileFetchException When profile cannot be fetched or parsed
     */
    public function fetch(string $profileUrl): Profile;
}
