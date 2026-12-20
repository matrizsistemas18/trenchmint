<?php
/**
 * Tests for trenchmint
 */

use PHPUnit\Framework\TestCase;
use Trenchmint\Trenchmint;

class TrenchmintTest extends TestCase {
    private Trenchmint $instance;

    protected function setUp(): void {
        $this->instance = new Trenchmint(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Trenchmint::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
