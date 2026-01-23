<?php
namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Example;

final class ExampleTest extends TestCase
{
    public function testHello(): void
    {
        $example = new Example();
        $this->assertSame('Hola mundo!', $example->hello());
    }
}
