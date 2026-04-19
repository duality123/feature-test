<?php

namespace Tests\Unit\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\LoginController;
use App\Services\Contracts\LoginServiceInterface;

class LoginControllerTest extends TestCase
{
    protected $service;
    protected LoginController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = Mockery::mock(LoginServiceInterface::class);
        $this->controller = new LoginController($this->service);
    }

    /** @test */
    public function test_log_in_successfully()
    {
        $credentials = [
            'email' => 'test@example.com',
            'password' => 'secret'
        ];

        $this->service
            ->shouldReceive('login')
            ->once()
            ->with($credentials)
            ->andReturn([
                'error' => false,
                'user' => ['id' => 1, 'email' => 'test@example.com'],
                'token' => 'fake-token'
            ]);

        $request = Request::create('/login', 'POST', $credentials);

        $response = $this->controller->login($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());

        $data = $response->getData(true);

        $this->assertFalse($data['error']);
        $this->assertEquals('fake-token', $data['token']);
    }

    /** @test */
    public function test_return_401_on_failed_login()
    {
        $credentials = [
            'email' => 'wrong@example.com',
            'password' => 'wrong'
        ];

        $this->service
            ->shouldReceive('login')
            ->once()
            ->with($credentials)
            ->andReturn([
                'error' => true,
                'message' => 'Invalid credentials'
            ]);

        $request = Request::create('/login', 'POST', $credentials);

        $response = $this->controller->login($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(401, $response->getStatusCode());

        $data = $response->getData(true);

        $this->assertEquals('Invalid credentials', $data['message']);
    }

    /** @test */
    public function test_fail_validation_when_fields_missing()
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $request = Request::create('/login', 'POST', []);

        $this->controller->login($request);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}