<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model;

/**
 * The `ucp` object in discovery profiles and responses.
 */
final readonly class Ucp
{
    /**
     * @param array<string, Service> $services
     * @param array<Capability> $capabilities
     */
    public function __construct(
        public string $version,
        public array $services = [],
        public array $capabilities = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        $services = [];
        foreach ($data['services'] ?? [] as $name => $serviceData) {
            $services[$name] = Service::fromArray($serviceData);
        }

        $capabilities = [];
        foreach ($data['capabilities'] ?? [] as $capabilityData) {
            $capabilities[] = Capability::fromArray($capabilityData);
        }

        return new self(
            version: $data['version'],
            services: $services,
            capabilities: $capabilities,
        );
    }

    public function toArray(): array
    {
        $data = [
            'version' => $this->version,
            'services' => [],
            'capabilities' => [],
        ];

        foreach ($this->services as $name => $service) {
            $data['services'][$name] = $service->toArray();
        }

        foreach ($this->capabilities as $capability) {
            $data['capabilities'][] = $capability->toArray();
        }

        return $data;
    }

    public function getCapability(string $name): ?Capability
    {
        foreach ($this->capabilities as $capability) {
            if ($capability->name === $name) {
                return $capability;
            }
        }

        return null;
    }

    public function hasCapability(string $name): bool
    {
        return $this->getCapability($name) !== null;
    }
}
