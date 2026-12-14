<?php
/**
 * Tests for CryptoNodeKit
 */

use PHPUnit\Framework\TestCase;
use Cryptonodekit\Cryptonodekit;

class CryptonodekitTest extends TestCase {
    private Cryptonodekit $instance;

    protected function setUp(): void {
        $this->instance = new Cryptonodekit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptonodekit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
