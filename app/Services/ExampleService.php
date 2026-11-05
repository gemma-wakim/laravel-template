<?php

namespace App\Services;

class ExampleService
{
    /**
     * Services hold the business logic.
     * Controllers call them, and they never read the HTTP request directly.
     */
    public function greet(string $name): string
    {
        return "Hello, {$name}";
    }
}
