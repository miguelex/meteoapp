<?php

declare(strict_types=1);

namespace Tests\Unit\Core;

use App\Core\Router;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    private Router $router;

    protected function setUp(): void
    {
        $this->router = new Router();
    }

    public function test_can_register_get_route(): void
    {
        $this->router->get('/test', fn() => 'OK');
        
        $this->assertTrue($this->router->hasRoute('GET', '/test'));
    }

    public function test_can_register_post_route(): void
    {
        $this->router->post('/test', fn() => 'OK');
        
        $this->assertTrue($this->router->hasRoute('POST', '/test'));
    }

    public function test_can_dispatch_route(): void
    {
        $this->router->get('/hello', fn() => 'Hello World');
        
        $result = $this->router->dispatch('GET', '/hello');
        
        $this->assertEquals('Hello World', $result);
    }

    public function test_returns_null_for_unknown_route(): void
    {
        $result = $this->router->dispatch('GET', '/unknown');
        
        $this->assertNull($result);
    }

    public function test_can_register_multiple_routes(): void
    {
        $this->router->get('/home', fn() => 'Home');
        $this->router->get('/about', fn() => 'About');
        $this->router->post('/contact', fn() => 'Contact');
        
        $this->assertTrue($this->router->hasRoute('GET', '/home'));
        $this->assertTrue($this->router->hasRoute('GET', '/about'));
        $this->assertTrue($this->router->hasRoute('POST', '/contact'));
    }
}