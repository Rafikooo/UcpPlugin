<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model\Message;

final class ErrorMessageFactory
{
    public static function versionUnsupported(string $version): ErrorMessage
    {
        return new ErrorMessage(
            code: ErrorCode::VERSION_UNSUPPORTED,
            content: sprintf('Version %s is not supported.', $version),
            severity: Severity::RequiresBuyerInput,
        );
    }

    public static function capabilityUnsupported(string $capability): ErrorMessage
    {
        return new ErrorMessage(
            code: ErrorCode::CAPABILITY_UNSUPPORTED,
            content: sprintf('Capability %s is not supported.', $capability),
            severity: Severity::RequiresBuyerInput,
        );
    }

    public static function missing(string $field, ?string $path = null): ErrorMessage
    {
        return new ErrorMessage(
            code: ErrorCode::MISSING,
            content: sprintf('Required field %s is missing.', $field),
            severity: Severity::Recoverable,
            path: $path,
        );
    }

    public static function invalid(string $field, string $reason, ?string $path = null): ErrorMessage
    {
        return new ErrorMessage(
            code: ErrorCode::INVALID,
            content: sprintf('Field %s is invalid: %s', $field, $reason),
            severity: Severity::Recoverable,
            path: $path,
        );
    }

    public static function outOfStock(?string $path = null): ErrorMessage
    {
        return new ErrorMessage(
            code: ErrorCode::OUT_OF_STOCK,
            content: 'Item is out of stock.',
            severity: Severity::RequiresBuyerInput,
            path: $path,
        );
    }
}
