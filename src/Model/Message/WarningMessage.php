<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model\Message;

final readonly class WarningMessage
{
    public function __construct(
        public string $code,
        public string $content,
        public ?string $path = null,
        public ContentType $contentType = ContentType::Plain,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'type' => 'warning',
            'code' => $this->code,
            'content' => $this->content,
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
