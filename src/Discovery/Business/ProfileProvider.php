<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Business;

use Sylius\UcpPlugin\Model\Capability;
use Sylius\UcpPlugin\Model\Profile;
use Sylius\UcpPlugin\Model\Service;
use Sylius\UcpPlugin\Model\ServiceTransport;
use Sylius\UcpPlugin\Model\Ucp;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final readonly class ProfileProvider implements ProfileProviderInterface
{
    private const UCP_VERSION = '2026-01-11';
    private const UCP_SPEC_BASE = 'https://ucp.dev';

    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
    ) {
    }

    public function getProfile(): Profile
    {
        $baseUrl = $this->getBaseUrl();

        return new Profile(
            ucp: new Ucp(
                version: self::UCP_VERSION,
                services: [
                    'dev.ucp.shopping' => new Service(
                        version: self::UCP_VERSION,
                        spec: self::UCP_SPEC_BASE . '/specification/overview',
                        rest: new ServiceTransport(
                            schema: self::UCP_SPEC_BASE . '/services/shopping/rest.openapi.json',
                            endpoint: $baseUrl . '/ucp/v1',
                        ),
                    ),
                ],
                capabilities: [
                    new Capability(
                        name: 'dev.ucp.shopping.checkout',
                        version: self::UCP_VERSION,
                        spec: self::UCP_SPEC_BASE . '/specification/checkout',
                        schema: self::UCP_SPEC_BASE . '/schemas/shopping/checkout.json',
                    ),
                ],
            ),
        );
    }

    private function getBaseUrl(): string
    {
        $url = $this->urlGenerator->generate('sylius_shop_homepage', [], UrlGeneratorInterface::ABSOLUTE_URL);

        return preg_replace('#/[a-z]{2}_[A-Z]{2}/?$#', '', rtrim($url, '/')) ?? rtrim($url, '/');
    }
}
