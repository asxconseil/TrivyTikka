<?php
/**
 * Tests for TrivyTikka
 */

use PHPUnit\Framework\TestCase;
use Trivytikka\Trivytikka;

class TrivytikkaTest extends TestCase {
    private Trivytikka $instance;

    protected function setUp(): void {
        $this->instance = new Trivytikka(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Trivytikka::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
