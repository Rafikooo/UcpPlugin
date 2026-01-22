<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Discovery\Platform;

use Sylius\UcpPlugin\Discovery\Exception\ProfileFetchException;
use Sylius\UcpPlugin\Model\Profile;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class ProfileFetcher implements ProfileFetcherInterface
{
    private const CACHE_PREFIX = 'ucp_profile_';
    private const DEFAULT_TTL = 600;

    public function __construct(
        private HttpClientInterface $httpClient,
        private ?CacheInterface $cache = null,
        private int $cacheTtl = self::DEFAULT_TTL,
    ) {
    }

    public function fetch(string $profileUrl): Profile
    {
        if ($this->cache === null) {
            return $this->doFetch($profileUrl);
        }

        $cacheKey = self::CACHE_PREFIX . md5($profileUrl);

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($profileUrl): Profile {
            $item->expiresAfter($this->cacheTtl);

            return $this->doFetch($profileUrl);
        });
    }

    private function doFetch(string $profileUrl): Profile
    {
        try {
            $response = $this->httpClient->request('GET', $profileUrl, [
                'headers' => [
                    'Accept' => 'application/json',
                ],
            ]);

            $statusCode = $response->getStatusCode();
            if ($statusCode !== 200) {
                throw ProfileFetchException::networkError($profileUrl, sprintf('HTTP %d', $statusCode));
            }

            $content = $response->getContent();
        } catch (ProfileFetchException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw ProfileFetchException::networkError($profileUrl, $e->getMessage());
        }

        $data = json_decode($content, true);
        if (!is_array($data)) {
            throw ProfileFetchException::invalidJson($profileUrl);
        }

        if (!isset($data['ucp'])) {
            throw ProfileFetchException::invalidStructure($profileUrl, 'missing "ucp" key');
        }

        try {
            return Profile::fromArray($data);
        } catch (\Throwable $e) {
            throw ProfileFetchException::invalidStructure($profileUrl, $e->getMessage());
        }
    }
}
