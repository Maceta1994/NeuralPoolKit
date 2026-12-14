<?php
/**
 * Tests for NeuralPoolKit
 */

use PHPUnit\Framework\TestCase;
use Neuralpoolkit\Neuralpoolkit;

class NeuralpoolkitTest extends TestCase {
    private Neuralpoolkit $instance;

    protected function setUp(): void {
        $this->instance = new Neuralpoolkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralpoolkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
