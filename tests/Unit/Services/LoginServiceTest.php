<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\User;
use App\Services\LoginService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class LoginServiceTest extends TestCase
{
    use RefreshDatabase;

    protected LoginService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LoginService();
    }

    /** @test */
    public function test_login_successfully()
    {
        $password = 'secret123';

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make($password),
        ]);

        $result = $this->service->login([
            'email' => 'test@example.com',
            'password' => $password,
        ]);

        $this->assertFalse($result['error']);
        $this->assertEquals($user->id, $result['user']->id);
        $this->assertNotEmpty($result['token']);
    }

    /** @test */
    public function test_email_not_found()
    {
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);

        $this->service->login([
            'email' => 'notfound@example.com',
            'password' => 'whatever',
        ]);
    }

    /** @test */
    public function test_password_is_wrong()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('correct-password'),
        ]);

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);

        $this->service->login([
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);
    }

    /** @test */
    public function test_deletes_old_tokens_and_creates_new_one()
    {
        $password = 'secret123';

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make($password),
        ]);

        $user->createToken('old-token-1');
        $user->createToken('old-token-2');

        $this->assertCount(2, $user->tokens);

        $result = $this->service->login([
            'email' => 'test@example.com',
            'password' => $password,
        ]);

        $user->refresh();

        $this->assertCount(1, $user->tokens);
        $this->assertNotEmpty($result['token']);
    }
    protected function tearDown(): void
    {
        parent::tearDown();
    }

}
