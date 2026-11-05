<?php

namespace Tests\Unit;

use App\Services\ExampleService;
use PHPUnit\Framework\TestCase;

class ExampleServiceTest extends TestCase
{
    public function test_it_greets_by_name(): void
    {
        $service = new ExampleService();

        $this->assertSame('Hello, Sara', $service->greet('Sara'));
    }
}
