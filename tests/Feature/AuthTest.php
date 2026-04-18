<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login(): void
    {
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $this->postJson('/api/auth/register', [
            'name' => 'John', 'email' => 'john@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertCreated()->assertJsonPath('success', true);

        $this->postJson('/api/auth/login', [
            'email' => 'john@example.com', 'password' => 'password123',
        ])->assertOk()->assertJsonPath('data.user.email', 'john@example.com');
    }
}
