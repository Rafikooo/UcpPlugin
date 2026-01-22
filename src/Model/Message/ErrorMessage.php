<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model\Message;

final readonly class ErrorMessage
{
    public function __construct(
        public string $code,
        public string $content,
        public Severity $severity,
        public ?string $path = null,
        public ContentType $contentType = ContentType::Plain,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'type' => 'error',
            'code' => $this->code,
            'content' => $this->content,
            'severity' => $this->severity->value,
        ];

        if ($this->path !== null) {
            $data['path'] = $this->path;
        }

        if ($this->contentType !== ContentType::Plain) {
            $data['content_type'] = $this->contentType->value;
        }

        return $data;
    }
}
