<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model\Message;

/**
 * Predefined error codes from UCP spec.
 * Freeform codes are also allowed.
 */
final class ErrorCode
{
    public const MISSING = 'missing';
    public const INVALID = 'invalid';
    public const OUT_OF_STOCK = 'out_of_stock';
    public const PAYMENT_DECLINED = 'payment_declined';
    public const REQUIRES_SIGN_IN = 'requires_sign_in';
    public const REQUIRES_3DS = 'requires_3ds';
    public const REQUIRES_IDENTITY_LINKING = 'requires_identity_linking';

    // Freeform codes for negotiation errors
    public const VERSION_UNSUPPORTED = 'version_unsupported';
    public const CAPABILITY_UNSUPPORTED = 'capability_unsupported';
}
