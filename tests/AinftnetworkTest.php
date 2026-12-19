<?php
/**
 * Tests for AINFTNetwork
 */

use PHPUnit\Framework\TestCase;
use Ainftnetwork\Ainftnetwork;

class AinftnetworkTest extends TestCase {
    private Ainftnetwork $instance;

    protected function setUp(): void {
        $this->instance = new Ainftnetwork(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftnetwork::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
