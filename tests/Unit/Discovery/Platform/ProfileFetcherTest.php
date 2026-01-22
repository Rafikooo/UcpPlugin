<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\Discovery\Platform;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Discovery\Exception\ProfileFetchException;
use Sylius\UcpPlugin\Discovery\Platform\ProfileFetcher;
use Sylius\UcpPlugin\Model\Profile;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class ProfileFetcherTest extends TestCase
{
    private const VALID_PROFILE_JSON = <<<'JSON'
{
  "ucp": {
    "version": "2026-01-11",
    "capabilities": [
      {
        "name": "dev.ucp.shopping.checkout",
        "version": "2026-01-11",
        "spec": "https://ucp.dev/specs/checkout",
        "schema": "https://ucp.dev/schemas/shopping/checkout.json"
      }
    ]
  }
}
JSON;

    public function testItFetchesValidProfile(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(self::VALID_PROFILE_JSON, ['http_code' => 200]),
        ]);

        $fetcher = new ProfileFetcher($httpClient);
        $profile = $fetcher->fetch('https://platform.example/profile.json');

        $this->assertSame('2026-01-11', $profile->ucp->version);
        $this->assertCount(1, $profile->ucp->capabilities);
        $this->assertTrue($profile->ucp->hasCapability('dev.ucp.shopping.checkout'));
    }

    public function testItCachesProfile(): void
    {
        $callCount = 0;
        $httpClient = new MockHttpClient(function () use (&$callCount) {
            $callCount++;
            return new MockResponse(self::VALID_PROFILE_JSON, ['http_code' => 200]);
        });

        $cache = new ArrayAdapter();
        $fetcher = new ProfileFetcher($httpClient, $cache);

        // First fetch - should call HTTP
        $profile1 = $fetcher->fetch('https://platform.example/profile.json');
        $this->assertSame(1, $callCount);

        // Second fetch - should use cache
        $profile2 = $fetcher->fetch('https://platform.example/profile.json');
        $this->assertSame(1, $callCount); // Still 1, no new HTTP call

        $this->assertEquals($profile1->ucp->version, $profile2->ucp->version);
    }

    public function testItThrowsOnHttpError(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse('Not Found', ['http_code' => 404]),
        ]);

        $fetcher = new ProfileFetcher($httpClient);

        $this->expectException(ProfileFetchException::class);
        $this->expectExceptionMessage('HTTP 404');

        $fetcher->fetch('https://platform.example/profile.json');
    }

    public function testItThrowsOnInvalidJson(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse('not json', ['http_code' => 200]),
        ]);

        $fetcher = new ProfileFetcher($httpClient);

        $this->expectException(ProfileFetchException::class);
        $this->expectExceptionMessage('not valid JSON');

        $fetcher->fetch('https://platform.example/profile.json');
    }

    public function testItThrowsOnMissingUcpKey(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse('{"foo": "bar"}', ['http_code' => 200]),
        ]);

        $fetcher = new ProfileFetcher($httpClient);

        $this->expectException(ProfileFetchException::class);
        $this->expectExceptionMessage('missing "ucp" key');

        $fetcher->fetch('https://platform.example/profile.json');
    }
}
