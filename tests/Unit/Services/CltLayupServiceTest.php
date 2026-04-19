<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\Supplier;
use App\Models\CltLayup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\CltLayupService;

class CltLayupServiceTest extends TestCase
{
    use RefreshDatabase;

    protected CltLayupService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CltLayupService();
    }

    public function test_create_layup_for_supplier()
    {
        $supplier = Supplier::factory()->create();

        $layup = $this->service->createForSupplier($supplier, [
            'name' => 'Test Layup',
        ]);

        $this->assertDatabaseHas('clt_layups', [
            'id' => $layup->id,
            'name' => 'Test Layup',
            'supplier_id' => $supplier->id,
        ]);
    }

    public function test_get_paginated_layups()
    {
        $supplier = Supplier::factory()->create();

        CltLayup::factory()->count(5)->create([
            'supplier_id' => $supplier->id,
        ]);

        $result = $this->service->getPaginated($supplier, 1, 10);

        $this->assertEquals(5, $result->total());
    }

    public function test_update_layup()
    {
        $layup = CltLayup::factory()->create();

        $updated = $this->service->update($layup, [
            'name' => 'Updated Name',
        ]);

        $this->assertEquals('Updated Name', $updated->name);

        $this->assertDatabaseHas('clt_layups', [
            'id' => $layup->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_delete_layup()
    {
        $layup = CltLayup::factory()->create();

        $this->service->delete($layup);

        $this->assertDatabaseMissing('clt_layups', [
            'id' => $layup->id,
        ]);
    }

    public function test_load_layup_with_layers()
    {
        $layup = CltLayup::factory()
            ->hasLayers(3)
            ->create();

        $result = $this->service->findWithRelations($layup);

        $this->assertCount(3, $result->layers);
    }
    protected function tearDown(): void
    {
        parent::tearDown();
    }
}
