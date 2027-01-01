<?php

namespace Test\Hal\Component\Json;

use Hal\Component\Json\JsonEncoder;
use PHPUnit\Framework\TestCase;

class JsonEncoderTest extends TestCase
{
    public function testInvalidUtf8DoesNotProduceAnEmptyReport()
    {
        $json = JsonEncoder::encode(['valid' => 'ok', 'invalid' => "caf\xE9"]);

        $decoded = json_decode($json, true);
        $this->assertSame('ok', $decoded['valid']);
        $this->assertArrayHasKey('invalid', $decoded);
    }

    public function testThrowsWhenValueCannotBeEncoded()
    {
        if (!defined('JSON_INVALID_UTF8_SUBSTITUTE')) {
            $this->markTestSkipped('Before PHP 7.2 partial output replaces NAN with 0.');
        }
        $this->expectException('RuntimeException');

        JsonEncoder::encode(NAN);
    }
}
