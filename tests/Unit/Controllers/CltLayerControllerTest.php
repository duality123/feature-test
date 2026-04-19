<?php

namespace Tests\Unit\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Http\Controllers\CltLayerController;
use App\Services\Contracts\CltLayerServiceInterface;
use App\Models\Supplier;
use App\Models\CltLayup;
use App\Models\CltLayer;

class CltLayerControllerTest extends TestCase
{
    protected $service;
    protected CltLayerController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = Mockery::mock(CltLayerServiceInterface::class);
        $this->controller = new CltLayerController($this->service);
    }

    /** @test */
    public function test_get_paginated_layers()
    {
        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->supplier_id = 1;

        $paginator = Mockery::mock(LengthAwarePaginator::class);

        $this->service
            ->shouldReceive('getPaginated')
            ->once()
            ->with($layup, 1, 10)
            ->andReturn($paginator); // ✅ must be paginator

        $request = Request::create('/layers', 'GET', [
            'page' => 1,
            'limit' => 10
        ]);

        $response = $this->controller->index($request, $supplier, $layup);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    /** @test */
    public function test_create_layer()
    {
        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->supplier_id = 1;

        $layer = new CltLayer();

        $this->service
            ->shouldReceive('createForLayup')
            ->once()
            ->with($layup, [
                'layer_order' => 1,
                'thickness' => 10,
                'width' => 100,
                'angle' => 90,
            ])
            ->andReturn($layer); // ✅ must be CltLayer

        $request = Request::create('/layers', 'POST', [
            'layer_order' => 1,
            'thickness' => 10,
            'width' => 100,
            'angle' => 90,
        ]);

        $response = $this->controller->store($request, $supplier, $layup);

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_get_single_layer()
    {
        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->id = 10;
        $layup->supplier_id = 1;

        $layer = new CltLayer();
        $layer->layup_id = 10;

        $this->service
            ->shouldReceive('findWithRelations')
            ->once()
            ->with($layer)
            ->andReturn($layer); // ✅ must be CltLayer

        $response = $this->controller->show($supplier, $layup, $layer);

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_update_layer()
    {
        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->id = 10;
        $layup->supplier_id = 1;

        $layer = new CltLayer();
        $layer->layup_id = 10;

        $updatedLayer = new CltLayer();

        $this->service
            ->shouldReceive('update')
            ->once()
            ->with($layer, ['thickness' => 20])
            ->andReturn($updatedLayer); // ✅ must be CltLayer

        $request = Request::create('/layers/1', 'PUT', [
            'thickness' => 20
        ]);

        $response = $this->controller->update($request, $supplier, $layup, $layer);

        $this->assertEquals(201, $response->getStatusCode());
    }

    /** @test */
    public function test_delete_layer()
    {
        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->id = 10;
        $layup->supplier_id = 1;

        $layer = new CltLayer();
        $layer->layup_id = 10;

        $this->service
            ->shouldReceive('delete')
            ->once()
            ->with($layer);

        $response = $this->controller->destroy($supplier, $layup, $layer);

        $this->assertEquals(204, $response->getStatusCode());
    }

    /** @test */
    public function test_return_404_when_relationship_invalid()
    {
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);

        $supplier = new Supplier();
        $supplier->id = 1;

        $layup = new CltLayup();
        $layup->id = 10;
        $layup->supplier_id = 999; // ❌ mismatch

        $layer = new CltLayer();
        $layer->layup_id = 10;

        $this->controller->index(Request::create('/layers', 'GET'), $supplier, $layup);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}