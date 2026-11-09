<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiPingTest extends TestCase
{
    public function test_ping_returns_pong(): void
    {
        $response = $this->getJson('/api/ping');

        $response->assertOk()->assertJson(['message' => 'pong']);
    }
}
