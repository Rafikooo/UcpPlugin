<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Checkout\Model;

use Sylius\UcpPlugin\Model\Ucp;

final readonly class CheckoutResponse
{
    /**
     * @param array<LineItemResponse> $lineItems
     * @param array<string, string> $links
     * @param array<mixed> $messages
     */
    public function __construct(
        public Ucp $ucp,
        public string $id,
        public CheckoutStatus $status,
        public string $currency,
        public array $lineItems,
        public CheckoutTotals $totals,
        public array $links = [],
        public array $messages = [],
        public ?string $continueUrl = null,
        public ?\DateTimeInterface $expiresAt = null,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'ucp' => $this->ucp->toArray(),
            'id' => $this->id,
            'status' => $this->status->value,
            'currency' => $this->currency,
            'line_items' => array_map(
                static fn (LineItemResponse $item) => $item->toArray(),
                $this->lineItems,
            ),
            'totals' => $this->totals->toArray(),
            'links' => $this->links,
            'payment' => [
                'handlers' => [],
                'instruments' => [],
            ],
        ];

        if ($this->messages !== []) {
            $data['messages'] = $this->messages;
        }

        if ($this->continueUrl !== null) {
            $data['continue_url'] = $this->continueUrl;
        }

        if ($this->expiresAt !== null) {
            $data['expires_at'] = $this->expiresAt->format(\DateTimeInterface::RFC3339);
        }

        return $data;
    }
}
