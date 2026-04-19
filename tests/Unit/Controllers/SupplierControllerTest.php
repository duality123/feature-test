<?php

namespace Tests\Unit\Controllers;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Http\Controllers\SupplierController;
use App\Services\Contracts\SupplierServiceInterface;
use App\Models\Supplier;

class SupplierControllerTest extends TestCase
{
    protected $service;
    protected SupplierController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = Mockery::mock(SupplierServiceInterface::class);
        $this->controller = new SupplierController($this->service);
    }

    /** @test */
    public function test_get_paginated_suppliers()
    {
        $paginator = Mockery::mock(LengthAwarePaginator::class);

        $this->service
            ->shouldReceive('getPaginated')
            ->once()
            ->with(1, 10, null)
            ->andReturn($paginator); // ✅ correct type

        $request = Request::create('/suppliers', 'GET', [
            'page' => 1,
            'limit' => 10
        ]);

        $response = $this->controller->index($request);

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_get_single_supplier()
    {
        $supplier = new Supplier();

        $resultSupplier = new Supplier();
        $resultSupplier->id = 1;

        $this->service
            ->shouldReceive('findWithRelations')
            ->once()
            ->with($supplier)
            ->andReturn($resultSupplier);

        $response = $this->controller->show($supplier);

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_create_supplier()
    {
        $createdSupplier = new Supplier();
        $createdSupplier->id = 1;
        $createdSupplier->name = 'Test';

        $this->service
            ->shouldReceive('create')
            ->once()
            ->with(['name' => 'Test'])
            ->andReturn($createdSupplier); // ✅ must be Supplier

        $request = Request::create('/suppliers', 'POST', [
            'name' => 'Test'
        ]);

        $response = $this->controller->store($request);

        $this->assertEquals(201, $response->getStatusCode());
    }

    /** @test */
    public function test_update_supplier()
    {
        $supplier = new Supplier();

        $updatedSupplier = new Supplier();
        $updatedSupplier->name = 'Updated';

        $this->service
            ->shouldReceive('update')
            ->once()
            ->with($supplier, ['name' => 'Updated'])
            ->andReturn($updatedSupplier); // ✅ MUST be Supplier

        $request = Request::create('/suppliers/1', 'PUT', [
            'name' => 'Updated'
        ]);

        $response = $this->controller->update($request, $supplier);

        $this->assertEquals(201, $response->getStatusCode());
    }

    /** @test */
    public function test_deletes_supplier()
    {
        $supplier = new Supplier();

        $this->service
            ->shouldReceive('delete')
            ->once()
            ->with($supplier);

        $response = $this->controller->destroy($supplier);

        $this->assertEquals(204, $response->getStatusCode());
    }
    /** @test */
    public function test_duplicate_imports_file()
    {
        $file = UploadedFile::fake()->createWithContent(
            'suppliers.json',
            json_encode([
                "name" => "Supplier Test",
                "layups" => [
                    [
                        "name" => "Layup 1",
                        "layers" => [
                            [
                                "layer_order" => 1,
                                "width" => 10,
                                "angle" => 90,
                                "name" => "Layer A",
                                "thickness" => 0.5
                            ],
                            [
                                "layer_order" => 2,
                                "width" => 20,
                                "angle" => 20,
                                "name" => "Layer 3",
                                "thickness" => 0.4
                            ]
                        ]
                    ]
                ]
            ])
        );
     
        $this->service
            ->shouldReceive('import')
            ->once()
            ->with(Mockery::type(UploadedFile::class))
            ->andReturn([
                'conflicts' => [] // important for 200 response
            ]);

        $request = Request::create('/import', 'POST', [], [], [
            'file' => $file
        ]);

        $response = $this->controller->import($request);

        $conflictFile = UploadedFile::fake()->createWithContent(
            'suppliers.json',
            json_encode([
                "name" => "Supplier Test",
                "layups" => [
                    [
                        "name" => "Layup 1",
                        "layers" => [
                            [
                                "layer_order" => 2,
                                "width" => 10,
                                "angle" => 90,
                                "name" => "Layer A",
                                "thickness" => 0.5
                            ],
                            [
                                "layer_order" => 2,
                                "width" => 20,
                                "angle" => 20,
                                "name" => "Layer 3",
                                "thickness" => 0.4
                            ]
                        ]
                    ]
                ]
            ])
        );

        $this->service
            ->shouldReceive('import')
            ->once()
            ->with(Mockery::type(UploadedFile::class))
            ->andReturn([
                'conflicts' => [
                        'layup' => "Layup 1",
                        'existing' => [
                            'layer_order' => 1,
                            'thickness' => 0.5,
                            'width' => 10,
                            'angle' => 90,
                        ],
                        'incoming' => [
                            'layer_order' => 2,
                            'thickness' => 0.5,
                            'width' => 10,
                            'angle' => 90,
                        ]
                    ]
            ]);
        $requestConflict = Request::create('/import', 'POST', [], [], [
            'file' => $conflictFile
        ]);

        $responseConflict = $this->controller->import($requestConflict);

        $this->assertInstanceOf(JsonResponse::class, $responseConflict);
        $this->assertEquals(422, $responseConflict->getStatusCode());
    }
    /** @test */
    public function test_imports_file()
    {
        $file = UploadedFile::fake()->createWithContent(
            'suppliers.json',
            json_encode([
                "name" => "Supplier Test",
                "layups" => [
                    [
                        "name" => "Layup 1",
                        "layers" => [
                            [
                                "layer_order" => 1,
                                "width" => 10,
                                "angle" => 90,
                                "name" => "Layer A",
                                "thickness" => 0.5
                            ],
                            [
                                "layer_order" => 1,
                                "width" => 10,
                                "angle" => 90,
                                "name" => "Layer A",
                                "thickness" => 0.5
                            ]
                        ]
                    ]
                ]
            ])
        );

     
        $this->service
            ->shouldReceive('import')
            ->once()
            ->with(Mockery::type(UploadedFile::class))
            ->andReturn([
                'conflicts' => [] // important for 200 response
            ]);

        $request = Request::create('/import', 'POST', [], [], [
            'file' => $file
        ]);

        $response = $this->controller->import($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_exports_supplier()
    {
        $supplier = new Supplier();

        $stream = new StreamedResponse(function () {
            echo 'data';
        });

        $this->service
            ->shouldReceive('export')
            ->once()
            ->with($supplier)
            ->andReturn($stream);

        $response = $this->controller->export($supplier);

        $this->assertInstanceOf(StreamedResponse::class, $response);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }



}

