<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\CltLayerService;

class CltLayerServiceTest extends TestCase
{
    use RefreshDatabase;

    protected CltLayerService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CltLayerService();
    }

    public function test_create_layer_for_layup()
    {
        $layup = CltLayup::factory()->create();

        $layer = $this->service->createForLayup($layup, [
            'layer_order' => 1,
            'thickness' => 10,
            'width' => 100,
            'angle' => 90,
        ]);

        $this->assertDatabaseHas('clt_layers', [
            'id' => $layer->id,
            'layup_id' => $layup->id,
        ]);
    }

    public function test_get_paginated_layers()
    {
        $layup = CltLayup::factory()->create();

        CltLayer::factory()->count(5)->create([
            'layup_id' => $layup->id,
        ]);

        $result = $this->service->getPaginated($layup, 1, 10);

        $this->assertEquals(5, $result->total());
    }

    public function test_update_layer()
    {
        $layer = CltLayer::factory()->create();

        $updated = $this->service->update($layer, [
            'layer_order' => 2,
            'thickness' => 20,
            'width' => 200,
            'angle' => 45,
        ]);

        $this->assertEquals(2, $updated->layer_order);

        $this->assertDatabaseHas('clt_layers', [
            'id' => $layer->id,
            'layer_order' => 2,
        ]);
    }

    public function test_delete_layer()
    {
        $layer = CltLayer::factory()->create();

        $this->service->delete($layer);

        $this->assertDatabaseMissing('clt_layers', [
            'id' => $layer->id,
        ]);
    }

    public function test_load_layer_with_layup()
    {
        $layer = CltLayer::factory()->create();

        $result = $this->service->findWithRelations($layer);

        $this->assertNotNull($result->layup);
    }
    protected function tearDown(): void
    {
        parent::tearDown();
    }

}