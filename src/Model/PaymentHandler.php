<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model;

final readonly class PaymentHandler
{
    /**
     * @param array<string> $instrumentSchemas
     * @param array<string, mixed> $config
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $version,
        public string $spec,
        public string $configSchema,
        public array $instrumentSchemas = [],
        public array $config = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            version: $data['version'],
            spec: $data['spec'],
            configSchema: $data['config_schema'],
            instrumentSchemas: $data['instrument_schemas'] ?? [],
            config: $data['config'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'version' => $this->version,
            'spec' => $this->spec,
            'config_schema' => $this->configSchema,
            'instrument_schemas' => $this->instrumentSchemas,
            'config' => $this->config,
        ];
    }
}
