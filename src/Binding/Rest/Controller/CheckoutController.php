<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Binding\Rest\Controller;

use Sylius\UcpPlugin\Checkout\Handler\CreateCheckoutHandlerInterface;
use Sylius\UcpPlugin\Checkout\Model\CreateCheckoutRequest;
use Sylius\UcpPlugin\EventListener\ResolvePlatformProfileListener;
use Sylius\UcpPlugin\Model\Profile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

final readonly class CheckoutController
{
    public function __construct(
        private CreateCheckoutHandlerInterface $createCheckoutHandler,
    ) {
    }

    public function create(Request $request): Response
    {
        $platformProfile = $this->getPlatformProfile($request);
        $payload = $this->getJsonPayload($request);

        $checkoutRequest = CreateCheckoutRequest::fromArray($payload);
        $response = $this->createCheckoutHandler->handle($checkoutRequest, $platformProfile);

        return new JsonResponse($response->toArray(), Response::HTTP_CREATED);
    }

    private function getPlatformProfile(Request $request): Profile
    {
        $profile = $request->attributes->get(ResolvePlatformProfileListener::ATTRIBUTE_PLATFORM_PROFILE);

        if (!$profile instanceof Profile) {
            throw new BadRequestHttpException('Missing UCP-Agent header or invalid platform profile.');
        }

        return $profile;
    }

    private function getJsonPayload(Request $request): array
    {
        $content = $request->getContent();
        $payload = json_decode($content, true);

        if (!is_array($payload)) {
            throw new BadRequestHttpException('Invalid JSON payload.');
        }

        return $payload;
    }
}
