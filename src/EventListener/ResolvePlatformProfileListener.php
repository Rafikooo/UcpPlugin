<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\EventListener;

use Sylius\UcpPlugin\Discovery\Platform\HeaderParserInterface;
use Sylius\UcpPlugin\Discovery\Platform\ProfileFetcherInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;

final readonly class ResolvePlatformProfileListener
{
    public const ATTRIBUTE_PLATFORM_PROFILE = '_ucp_platform_profile';
    public const ATTRIBUTE_PLATFORM_HEADERS = '_ucp_platform_headers';

    public function __construct(
        private HeaderParserInterface $headerParser,
        private ProfileFetcherInterface $profileFetcher,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $headers = $this->headerParser->parse($event->getRequest());
        if ($headers === null) {
            return;
        }

        $profile = $this->profileFetcher->fetch($headers->profileUrl);

        $request = $event->getRequest();
        $request->attributes->set(self::ATTRIBUTE_PLATFORM_HEADERS, $headers);
        $request->attributes->set(self::ATTRIBUTE_PLATFORM_PROFILE, $profile);
    }
}
