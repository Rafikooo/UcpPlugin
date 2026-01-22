<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Controller;

use Sylius\UcpPlugin\Discovery\Business\ProfileProviderInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final readonly class WellKnownController
{
    public function __construct(
        private ProfileProviderInterface $profileProvider,
    ) {
    }

    public function __invoke(): Response
    {
        $profile = $this->profileProvider->getProfile();

        return new JsonResponse($profile->toArray());
    }
}
