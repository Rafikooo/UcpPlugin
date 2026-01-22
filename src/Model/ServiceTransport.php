<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model;

final readonly class ServiceTransport
{
    public function __construct(
        public ?string $schema = null,
        public ?string $endpoint = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            schema: $data['schema'] ?? null,
            endpoint: $data['endpoint'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [];

        if ($this->schema !== null) {
            $data['schema'] = $this->schema;
        }

        if ($this->endpoint !== null) {
            $data['endpoint'] = $this->endpoint;
        }

        return $data;
    }
}
