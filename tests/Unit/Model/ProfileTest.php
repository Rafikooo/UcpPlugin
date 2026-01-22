<?php

declare(strict_types=1);

namespace Sylius\UcpPlugin\Tests\Unit\Model;

use PHPUnit\Framework\TestCase;
use Sylius\UcpPlugin\Model\Profile;

final class ProfileTest extends TestCase
{
    public function testItParsesBusinessProfile(): void
    {
        $json = <<<'JSON'
{
  "ucp": {
    "version": "2026-01-11",
    "services": {
      "dev.ucp.shopping": {
        "version": "2026-01-11",
        "spec": "https://ucp.dev/specification/overview",
        "rest": {
          "schema": "https://ucp.dev/services/shopping/rest.openapi.json",
          "endpoint": "https://business.example.com/ucp/v1"
        }
      }
    },
    "capabilities": [
      {
        "name": "dev.ucp.shopping.checkout",
        "version": "2026-01-11",
        "spec": "https://ucp.dev/specification/checkout",
        "schema": "https://ucp.dev/schemas/shopping/checkout.json"
      },
      {
        "name": "dev.ucp.shopping.fulfillment",
        "version": "2026-01-11",
        "spec": "https://ucp.dev/specification/fulfillment",
        "schema": "https://ucp.dev/schemas/shopping/fulfillment.json",
        "extends": "dev.ucp.shopping.checkout"
      }
    ]
  },
  "payment": {
    "handlers": [
      {
        "id": "business_tokenizer",
        "name": "com.example.business_tokenizer",
        "version": "2026-01-11",
        "spec": "https://example.com/specs/payments/business_tokenizer",
        "config_schema": "https://example.com/specs/payments/merchant_tokenizer.json",
        "instrument_schemas": ["https://ucp.dev/schemas/shopping/types/card_payment_instrument.json"],
        "config": {"type": "CARD"}
      }
    ]
  },
  "signing_keys": [
    {
      "kid": "business_2025",
      "kty": "EC"
    }
  ]
}
JSON;

        $profile = Profile::fromArray(json_decode($json, true));

        // Root level
        $this->assertNotNull($profile->ucp);
        $this->assertNotNull($profile->payment);
        $this->assertCount(1, $profile->signingKeys);

        // UCP metadata
        $this->assertSame('2026-01-11', $profile->ucp->version);
        $this->assertCount(1, $profile->ucp->services);
        $this->assertArrayHasKey('dev.ucp.shopping', $profile->ucp->services);
        $this->assertCount(2, $profile->ucp->capabilities);

        // Service
        $service = $profile->ucp->services['dev.ucp.shopping'];
        $this->assertSame('2026-01-11', $service->version);
        $this->assertNotNull($service->rest);
        $this->assertSame('https://business.example.com/ucp/v1', $service->rest->endpoint);

        // Capabilities
        $this->assertTrue($profile->ucp->hasCapability('dev.ucp.shopping.checkout'));
        $this->assertTrue($profile->ucp->hasCapability('dev.ucp.shopping.fulfillment'));
        $this->assertFalse($profile->ucp->hasCapability('dev.ucp.shopping.discount'));

        $fulfillment = $profile->ucp->getCapability('dev.ucp.shopping.fulfillment');
        $this->assertNotNull($fulfillment);
        $this->assertSame('dev.ucp.shopping.checkout', $fulfillment->extends);

        // Payment
        $this->assertCount(1, $profile->payment->handlers);
        $handler = $profile->payment->handlers[0];
        $this->assertSame('business_tokenizer', $handler->id);
        $this->assertSame('CARD', $handler->config['type']);

        // Signing keys
        $this->assertSame('business_2025', $profile->signingKeys[0]['kid']);
    }

    public function testItParsesPlatformProfile(): void
    {
        $json = <<<'JSON'
{
  "ucp": {
    "version": "2026-01-11",
    "capabilities": [
      {
        "name": "dev.ucp.shopping.checkout",
        "version": "2026-01-11",
        "spec": "https://ucp.dev/specs/checkout",
        "schema": "https://ucp.dev/schemas/shopping/checkout.json"
      }
    ]
  }
}
JSON;

        $profile = Profile::fromArray(json_decode($json, true));

        $this->assertSame('2026-01-11', $profile->ucp->version);
        $this->assertCount(0, $profile->ucp->services);
        $this->assertCount(1, $profile->ucp->capabilities);
        $this->assertNull($profile->payment);
        $this->assertCount(0, $profile->signingKeys);
    }

    public function testItSerializesToArray(): void
    {
        $json = <<<'JSON'
{
  "ucp": {
    "version": "2026-01-11",
    "services": {
      "dev.ucp.shopping": {
        "version": "2026-01-11",
        "spec": "https://ucp.dev/specification/overview",
        "rest": {
          "schema": "https://ucp.dev/services/shopping/rest.openapi.json",
          "endpoint": "https://business.example.com/ucp/v1"
        }
      }
    },
    "capabilities": [
      {
        "name": "dev.ucp.shopping.checkout",
        "version": "2026-01-11",
        "spec": "https://ucp.dev/specification/checkout",
        "schema": "https://ucp.dev/schemas/shopping/checkout.json"
      }
    ]
  }
}
JSON;

        $profile = Profile::fromArray(json_decode($json, true));
        $output = $profile->toArray();

        $this->assertArrayHasKey('ucp', $output);
        $this->assertSame('2026-01-11', $output['ucp']['version']);
        $this->assertArrayHasKey('dev.ucp.shopping', $output['ucp']['services']);
        $this->assertCount(1, $output['ucp']['capabilities']);
        $this->assertArrayNotHasKey('payment', $output);
        $this->assertArrayNotHasKey('signing_keys', $output);
    }
}
