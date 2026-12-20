<?php
/**
 * Tests for reefvault
 */

use PHPUnit\Framework\TestCase;
use Reefvault\Reefvault;

class ReefvaultTest extends TestCase {
    private Reefvault $instance;

    protected function setUp(): void {
        $this->instance = new Reefvault(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Reefvault::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
