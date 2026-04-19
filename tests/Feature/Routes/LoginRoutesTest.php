<?php

namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginRoutesTest extends TestCase
{
    use RefreshDatabase;
    /** @test */
    public function login_route_is_accessible()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);

        // just make sure route exists
        $this->assertNotEquals(404, $response->getStatusCode());
    }

    /** @test */
    public function user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'error',
            'user',
            'token'
        ]);
    }

    /** @test */
    public function login_fails_with_invalid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password'
        ]);

        $response->assertStatus(401);

        $response->assertJsonStructure([
            'message'
        ]);
    }

    /** @test */
    public function login_fails_with_missing_fields()
    {
        $response = $this->postJson('/api/login', []);

        $response->assertStatus(422); // validation error

        $response->assertJsonValidationErrors([
            'email',
            'password'
        ]);
    }

    /** @test */
    public function login_fails_with_invalid_email_format()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'not-an-email',
            'password' => 'password'
        ]);

        $response->assertStatus(422);

        $response->assertJsonValidationErrors([
            'email'
        ]);
    }
}