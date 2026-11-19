<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_refresh_returns_a_new_token(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->tokenById($user->id);

        $response = $this->withToken($token)->postJson('/api/refresh');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['token']);

        $this->assertNotSame($token, $response->json('token'));
    }

    public function test_refresh_without_token_is_rejected(): void
    {
        $this->postJson('/api/refresh')->assertUnauthorized();
    }

    public function test_refresh_with_invalid_token_is_rejected(): void
    {
        $this->withToken('not-a-real-token')
            ->postJson('/api/refresh')
            ->assertUnauthorized();
    }

    public function test_logout_invalidates_the_token(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->tokenById($user->id);

        $this->withToken($token)->postJson('/api/logout')->assertOk();

        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }
}
