<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\Supplier;
use App\Services\SupplierService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SupplierServiceTest extends TestCase
{
    use RefreshDatabase;

    protected SupplierService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new SupplierService();
    }

    /** @test */
    public function test_create_supplier()
    {
        $data = [
            'name' => 'Test Supplier'
        ];

        $supplier = $this->service->create($data);

        $this->assertDatabaseHas('suppliers', [
            'name' => 'Test Supplier'
        ]);

        $this->assertInstanceOf(Supplier::class, $supplier);
    }

    /** @test */
    public function test_update_supplier()
    {
        $supplier = Supplier::factory()->create([
            'name' => 'Old Name'
        ]);

        $updated = $this->service->update($supplier, [
            'name' => 'New Name'
        ]);

        $this->assertEquals('New Name', $updated->name);

        $this->assertDatabaseHas('suppliers', [
            'name' => 'New Name'
        ]);
    }

    /** @test */
    public function test_delete_supplier()
    {
        $supplier = Supplier::factory()->create();

        $this->service->delete($supplier);

        $this->assertDatabaseMissing('suppliers', [
            'id' => $supplier->id
        ]);
    }

    /** @test */
    public function test_find_supplier()
    {
        $supplier = Supplier::factory()->create();

        $found = $this->service->find($supplier);

        $this->assertEquals($supplier->id, $found->id);
    }

    /** @test */
    public function test_paginate_suppliers()
    {
        Supplier::factory()->count(15)->create();

        $result = $this->service->getPaginated(1, 10);

        $this->assertCount(10, $result->items());
        $this->assertEquals(15, $result->total());
    }

    /** @test */
    public function test_search_suppliers()
    {
        Supplier::factory()->create(['name' => 'Alpha']);
        Supplier::factory()->create(['name' => 'Beta']);

        $result = $this->service->getPaginated(1, 10, 'Alpha');

        $this->assertCount(1, $result->items());
        $this->assertEquals('Alpha', $result->items()[0]->name);
    }

    /** @test */
    public function test_export_supplier()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->service->export($supplier);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    /** @test */
    public function test_import_detects_conflicts()
    {
 
        $supplier = Supplier::factory()->create([
            'name' => 'Supplier Test'
        ]);

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'suppliers.json',
            json_encode([
                "name" => "Supplier Test", // same supplier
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

        $conflictFile = \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'suppliers.json',
            json_encode([
                "name" => "Supplier Test", // same supplier
                "layups" => [
                    [
                        "name" => "Layup 1",
                        "layers" => [
                            [
                                "layer_order" => 1,
                                "width" => 100,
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

        $this->service->import($file);
        $result = $this->service->import($conflictFile);
        $this->assertArrayHasKey('conflicts', $result);

        $this->assertNotEmpty($result['conflicts']); 
    }
    protected function tearDown(): void
    {
        parent::tearDown();
    }

}





