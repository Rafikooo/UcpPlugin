<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation;

use Sylius\UcpPlugin\Model\Ucp;

interface VersionValidatorInterface
{
    /**
     * Validate that Business and Platform UCP versions are compatible.
     *
     * @throws \Sylius\UcpPlugin\Negotiation\Exception\NegotiationFailedException
     */
    public function validate(Ucp $business, Ucp $platform): void;
}
