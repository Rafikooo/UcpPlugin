<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\Model\Message;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Model\Message\ContentType;
use Sylius\UcpPlugin\Model\Message\ErrorMessage;
use Sylius\UcpPlugin\Model\Message\Severity;

final class ErrorMessageTest extends TestCase
{
    public function testItSerializesToArrayWithRequiredFields(): void
    {
        $message = new ErrorMessage(
            code: 'invalid',
            content: 'Field is invalid.',
            severity: Severity::Recoverable,
        );

        $array = $message->toArray();

        $this->assertSame('error', $array['type']);
        $this->assertSame('invalid', $array['code']);
        $this->assertSame('Field is invalid.', $array['content']);
        $this->assertSame('recoverable', $array['severity']);
        $this->assertArrayNotHasKey('path', $array);
        $this->assertArrayNotHasKey('content_type', $array);
    }

    public function testItIncludesOptionalFields(): void
    {
        $message = new ErrorMessage(
            code: 'out_of_stock',
            content: 'Item is out of stock.',
            severity: Severity::RequiresBuyerInput,
            path: '$.line_items[0]',
            contentType: ContentType::Markdown,
        );

        $array = $message->toArray();

        $this->assertSame('$.line_items[0]', $array['path']);
        $this->assertSame('markdown', $array['content_type']);
    }
}
