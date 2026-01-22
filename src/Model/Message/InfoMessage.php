<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model\Message;

final readonly class InfoMessage
{
    public function __construct(
        public string $content,
        public ?string $code = null,
        public ?string $path = null,
        public ContentType $contentType = ContentType::Plain,
    ) {
    }

    public function toArray(): array
    {
        $data = [
            'type' => 'info',
            'content' => $this->content,
        ];

        if ($this->code !== null) {
            $data['code'] = $this->code;
        }

        if ($this->path !== null) {
            $data['path'] = $this->path;
        }

        if ($this->contentType !== ContentType::Plain) {
            $data['content_type'] = $this->contentType->value;
        }

        return $data;
    }
}
