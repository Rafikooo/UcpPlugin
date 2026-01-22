<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Negotiation\Exception;

use Sylius\UcpPlugin\Model\Message\ErrorMessage;

final class NegotiationFailedException extends \RuntimeException
{
    /** @var array<ErrorMessage> */
    private array $errors;

    public function __construct(ErrorMessage ...$errors)
    {
        $this->errors = $errors;
        parent::__construct('Capability negotiation failed.');
    }

    /** @return array<ErrorMessage> */
    public function getErrors(): array
    {
        return $this->errors;
    }

    public function toArray(): array
    {
        return [
            'status' => 'requires_escalation',
            'messages' => array_map(
                static fn (ErrorMessage $error) => $error->toArray(),
                $this->errors,
            ),
        ];
    }
}
