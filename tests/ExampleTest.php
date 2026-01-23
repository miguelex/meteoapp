<?php

namespace Tests;

use App\Example;
use PHPUnit\Framework\TestCase;

final class ExampleTest extends TestCase
{
    public function testHello(): void
    {
        $example = new Example();
        $this->assertSame('Hola mundo!', $example->hello());
    }
}
