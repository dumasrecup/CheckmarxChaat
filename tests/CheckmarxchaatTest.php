<?php
/**
 * Tests for CheckmarxChaat
 */

use PHPUnit\Framework\TestCase;
use Checkmarxchaat\Checkmarxchaat;

class CheckmarxchaatTest extends TestCase {
    private Checkmarxchaat $instance;

    protected function setUp(): void {
        $this->instance = new Checkmarxchaat(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Checkmarxchaat::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
