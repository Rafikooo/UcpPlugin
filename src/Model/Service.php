<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model;

final readonly class Service
{
    public function __construct(
        public string $version,
        public string $spec,
        public ?ServiceTransport $rest = null,
        public ?ServiceTransport $mcp = null,
        public ?ServiceTransport $a2a = null,
        public ?ServiceTransport $embedded = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            version: $data['version'],
            spec: $data['spec'],
            rest: isset($data['rest']) ? ServiceTransport::fromArray($data['rest']) : null,
            mcp: isset($data['mcp']) ? ServiceTransport::fromArray($data['mcp']) : null,
            a2a: isset($data['a2a']) ? ServiceTransport::fromArray($data['a2a']) : null,
            embedded: isset($data['embedded']) ? ServiceTransport::fromArray($data['embedded']) : null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'version' => $this->version,
            'spec' => $this->spec,
        ];

        if ($this->rest !== null) {
            $data['rest'] = $this->rest->toArray();
        }

        if ($this->mcp !== null) {
            $data['mcp'] = $this->mcp->toArray();
        }

        if ($this->a2a !== null) {
            $data['a2a'] = $this->a2a->toArray();
        }

        if ($this->embedded !== null) {
            $data['embedded'] = $this->embedded->toArray();
        }

        return $data;
    }
}
