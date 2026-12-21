<?php

namespace Tests\Unit;

use App\Support\PromptPayQr;
use PHPUnit\Framework\TestCase;

class PromptPayQrTest extends TestCase
{
    public function test_payload_contains_mobile_promptpay_id_amount_and_crc(): void
    {
        $payload = PromptPayQr::payload('0649398847', 1299.50);

        $this->assertStringStartsWith('000201010211', $payload);
        $this->assertStringContainsString('0066649398847', $payload);
        $this->assertStringContainsString('54071299.50', $payload);
        $this->assertMatchesRegularExpression('/6304[A-F0-9]{4}$/', $payload);
    }

    public function test_generate_svg_returns_embeddable_svg_data_uri(): void
    {
        $svg = PromptPayQr::generateSvg('0649398847', 1299.50);

        $this->assertStringStartsWith('data:image/svg+xml;base64,', $svg);
    }
}
