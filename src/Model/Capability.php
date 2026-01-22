<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model;

final readonly class Capability
{
    /**
     * @param array<string, mixed>|null $config Platform-specific config (e.g., callback URLs)
     */
    public function __construct(
        public string $name,
        public string $version,
        public string $spec,
        public string $schema,
        public ?string $extends = null,
        public ?array $config = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            version: $data['version'],
            spec: $data['spec'],
            schema: $data['schema'],
            extends: $data['extends'] ?? null,
            config: $data['config'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'version' => $this->version,
            'spec' => $this->spec,
            'schema' => $this->schema,
        ];

        if ($this->extends !== null) {
            $data['extends'] = $this->extends;
        }

        if ($this->config !== null) {
            $data['config'] = $this->config;
        }

        return $data;
    }
}
