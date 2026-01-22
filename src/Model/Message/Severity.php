<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model\Message;

enum Severity: string
{
    case Recoverable = 'recoverable';
    case RequiresBuyerInput = 'requires_buyer_input';
    case RequiresBuyerReview = 'requires_buyer_review';

    public function requiresEscalation(): bool
    {
        return $this !== self::Recoverable;
    }
}
