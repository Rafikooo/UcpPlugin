<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\EventListener;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Discovery\Platform\HeaderParserInterface;
use Sylius\UcpPlugin\Discovery\Platform\ProfileFetcherInterface;
use Sylius\UcpPlugin\Discovery\Platform\UcpRequestHeaders;
use Sylius\UcpPlugin\EventListener\ResolvePlatformProfileListener;
use Sylius\UcpPlugin\Model\Profile;
use Sylius\UcpPlugin\Model\Ucp;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\HttpKernelInterface;

final class ResolvePlatformProfileListenerTest extends TestCase
{
    public function testItResolvesPlatformProfileWhenUcpAgentHeaderPresent(): void
    {
        $profileUrl = 'https://platform.example/profile.json';
        $headers = new UcpRequestHeaders($profileUrl, 'sig', 'idem', 'req');
        $profile = new Profile(new Ucp('2026-01-11'));

        $request = Request::create('/any/path', 'POST');
        $request->headers->set('UCP-Agent', 'profile="' . $profileUrl . '"');

        $headerParser = $this->createMock(HeaderParserInterface::class);
        $headerParser->method('parse')
            ->with($request)
            ->willReturn($headers);

        $profileFetcher = $this->createMock(ProfileFetcherInterface::class);
        $profileFetcher->method('fetch')
            ->with($profileUrl)
            ->willReturn($profile);

        $listener = new ResolvePlatformProfileListener($headerParser, $profileFetcher);

        $event = new RequestEvent(
            $this->createMock(HttpKernelInterface::class),
            $request,
            HttpKernelInterface::MAIN_REQUEST,
        );

        $listener($event);

        $this->assertSame($profile, $request->attributes->get(ResolvePlatformProfileListener::ATTRIBUTE_PLATFORM_PROFILE));
        $this->assertSame($headers, $request->attributes->get(ResolvePlatformProfileListener::ATTRIBUTE_PLATFORM_HEADERS));
    }

    public function testItSkipsRequestsWithoutUcpAgentHeader(): void
    {
        $headerParser = $this->createMock(HeaderParserInterface::class);
        $headerParser->method('parse')->willReturn(null);

        $profileFetcher = $this->createMock(ProfileFetcherInterface::class);
        $profileFetcher->expects($this->never())->method('fetch');

        $listener = new ResolvePlatformProfileListener($headerParser, $profileFetcher);

        $request = Request::create('/any/path', 'POST');

        $event = new RequestEvent(
            $this->createMock(HttpKernelInterface::class),
            $request,
            HttpKernelInterface::MAIN_REQUEST,
        );

        $listener($event);

        $this->assertNull($request->attributes->get(ResolvePlatformProfileListener::ATTRIBUTE_PLATFORM_PROFILE));
    }

    public function testItSkipsSubRequests(): void
    {
        $headerParser = $this->createMock(HeaderParserInterface::class);
        $headerParser->expects($this->never())->method('parse');

        $profileFetcher = $this->createMock(ProfileFetcherInterface::class);

        $listener = new ResolvePlatformProfileListener($headerParser, $profileFetcher);

        $request = Request::create('/any/path', 'POST');
        $request->headers->set('UCP-Agent', 'profile="https://example.com"');

        $event = new RequestEvent(
            $this->createMock(HttpKernelInterface::class),
            $request,
            HttpKernelInterface::SUB_REQUEST,
        );

        $listener($event);

        $this->assertNull($request->attributes->get(ResolvePlatformProfileListener::ATTRIBUTE_PLATFORM_PROFILE));
    }
}
