<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model;

/**
 * The `payment` object in discovery profiles.
 */
final readonly class PaymentConfig
{
    /**
     * @param array<PaymentHandler> $handlers
     */
    public function __construct(
        public array $handlers = [],
    ) {
    }

    public static function fromArray(array $data): self
    {
        $handlers = [];
        foreach ($data['handlers'] ?? [] as $handlerData) {
            $handlers[] = PaymentHandler::fromArray($handlerData);
        }

        return new self(handlers: $handlers);
    }

    public function toArray(): array
    {
        return [
            'handlers' => array_map(
                static fn (PaymentHandler $handler) => $handler->toArray(),
                $this->handlers,
            ),
        ];
    }
}
