<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Model\Message;

enum ContentType: string
{
    case Plain = 'plain';
    case Markdown = 'markdown';
}
