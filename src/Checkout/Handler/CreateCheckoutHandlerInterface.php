<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Handler;

use Sylius\UcpPlugin\Checkout\Model\CheckoutResponse;
use Sylius\UcpPlugin\Checkout\Model\CreateCheckoutRequest;
use Sylius\UcpPlugin\Model\Profile;

interface CreateCheckoutHandlerInterface
{
    public function handle(CreateCheckoutRequest $request, Profile $platformProfile): CheckoutResponse;
}
