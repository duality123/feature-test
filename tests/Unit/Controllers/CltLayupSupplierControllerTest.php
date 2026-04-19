<?php

namespace Tests\Unit\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Http\Controllers\CltLayupController;
use App\Services\Contracts\CltLayupServiceInterface;
use App\Models\Supplier;
use App\Models\CltLayup;

class CltLayupControllerTest extends TestCase
{
    protected $service;
    protected CltLayupController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = Mockery::mock(CltLayupServiceInterface::class);
        $this->controller = new CltLayupController($this->service);
    }

    /** @test */
    public function test_get_paginated_layups()
    {
        $supplier = new Supplier();

        $paginator = Mockery::mock(LengthAwarePaginator::class);

        $this->service
            ->shouldReceive('getPaginated')
            ->once()
            ->with($supplier, 1, 10)
            ->andReturn($paginator);

        $request = Request::create('/layups', 'GET', [
            'page' => 1,
            'limit' => 10
        ]);

        $response = $this->controller->index($request, $supplier);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_create_layup()
    {
        $supplier = new Supplier();

        $layup = new CltLayup();
        $layup->name = 'Test';

        $this->service
            ->shouldReceive('createForSupplier')
            ->once()
            ->with($supplier, ['name' => 'Test'])
            ->andReturn($layup); // ✅ must be CltLayup

        $request = Request::create('/layups', 'POST', [
            'name' => 'Test'
        ]);

        $response = $this->controller->store($request, $supplier);

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_get_single_layup()
    {
        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->supplier_id = 1;

        $this->service
            ->shouldReceive('findWithRelations')
            ->once()
            ->with($layup)
            ->andReturn($layup);

        $response = $this->controller->show($supplier, $layup);

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_update_layup()
    {
        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->supplier_id = 1;

        $updatedLayup = new CltLayup();
        $updatedLayup->name = 'Updated';

        $this->service
            ->shouldReceive('update')
            ->once()
            ->with($layup, ['name' => 'Updated'])
            ->andReturn($updatedLayup); // ✅ must be CltLayup

        $request = Request::create('/layups/1', 'PUT', [
            'name' => 'Updated'
        ]);

        $response = $this->controller->update($request, $supplier, $layup);

        $this->assertEquals(201, $response->getStatusCode());
    }

    /** @test */
    public function test_delete_layup()
    {
        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->supplier_id = 1;

        $this->service
            ->shouldReceive('delete')
            ->once()
            ->with($layup);

        $response = $this->controller->destroy($supplier, $layup);

        $this->assertEquals(204, $response->getStatusCode());
    }

    /** @test */
    public function test_throw_404_if_layup_not_belongs_to_supplier()
    {
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);

        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->supplier_id = 999; // ❌ mismatch

        $this->controller->show($supplier, $layup);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}