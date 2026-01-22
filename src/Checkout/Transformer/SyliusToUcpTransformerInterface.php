<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Transformer;

interface SyliusToUcpTransformerInterface
{
    /**
     * Transform Sylius order array to UCP checkout response array.
     */
    public function transform(array $syliusOrder): array;
}
