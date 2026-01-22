<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model;

/**
 * UCP Discovery Profile - the root document.
 *
 * Published by Business at /.well-known/ucp
 * Published by Platform at arbitrary URL (referenced in UCP-Agent header)
 */
final readonly class Profile
{
    /**
     * @param array<array<string, mixed>> $signingKeys JWK format keys
     */
    public function __construct(
        public Ucp $ucp,
        public ?PaymentConfig $payment = null,
        public array $signingKeys = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            ucp: Ucp::fromArray($data['ucp']),
            payment: isset($data['payment']) ? PaymentConfig::fromArray($data['payment']) : null,
            signingKeys: $data['signing_keys'] ?? [],
        );
    }

    public function toArray(): array
    {
        $data = [
            'ucp' => $this->ucp->toArray(),
        ];

        if ($this->payment !== null && count($this->payment->handlers) > 0) {
            $data['payment'] = $this->payment->toArray();
        }

        if (count($this->signingKeys) > 0) {
            $data['signing_keys'] = $this->signingKeys;
        }

        return $data;
    }
}
