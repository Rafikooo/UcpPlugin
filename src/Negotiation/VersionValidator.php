<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation;

use Sylius\UcpPlugin\Model\Message\ErrorMessageFactory;
use Sylius\UcpPlugin\Model\Ucp;
use Sylius\UcpPlugin\Negotiation\Exception\NegotiationFailedException;

final readonly class VersionValidator implements VersionValidatorInterface
{
    public function validate(Ucp $business, Ucp $platform): void
    {
        if ($business->version !== $platform->version) {
            throw new NegotiationFailedException(
                ErrorMessageFactory::versionUnsupported($platform->version),
            );
        }
    }
}
