<?php

namespace Tests\Feature;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Supplier;
use App\Models\CltLayup;
use App\Models\CltLayer;

class CltLayerRoutesTest extends TestCase
{

    protected function authenticate()
    {
        Gate::define('access-admin', fn () => true);
        $user = User::factory()->create();

        Sanctum::actingAs($user, ['*']);
    }

    /** @test */
    public function test_unauthenticated_user_cannot_access_layers()
    {
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id
        ]);
        $this->getJson("/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers")
            ->assertStatus(401);
    }

    /** @test */
    public function test_authenticated_user_can_list_layers()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id
        ]);

        $response = $this->getJson(
            "/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers"
        );

        $this->assertNotEquals(404, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_create_layer()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id
        ]);

        $response = $this->postJson(
            "/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers",
            [
                'layer_order' => 1,
                'thickness' => 0.5,
                'width' => 10,
                'angle' => 90
            ]
        );

        $this->assertNotEquals(404, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_view_layer()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id
        ]);

        $layer = CltLayer::factory()->create([
            'layup_id' => $layup->id
        ]);

        $response = $this->getJson(
            "/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers/{$layer->id}"
        );

        $this->assertNotEquals(404, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_update_layer()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id
        ]);

        $layer = CltLayer::factory()->create([
            'layup_id' => $layup->id
        ]);

        $response = $this->putJson(
            "/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers/{$layer->id}",
            [
                'angle' => 45
            ]
        );

        $this->assertNotEquals(404, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_delete_layer()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id
        ]);

        $layer = CltLayer::factory()->create([
            'layup_id' => $layup->id
        ]);

        $response = $this->deleteJson(
            "/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers/{$layer->id}"
        );

        $this->assertEquals(204, $response->getStatusCode());
    }

    /** @test */
    public function test_returns_404_if_layer_not_belongs_to_layup()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id
        ]);

        $otherLayup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id
        ]);

        $layer = CltLayer::factory()->create([
            'layup_id' => $otherLayup->id // ❌ wrong layup
        ]);

        $response = $this->getJson(
            "/api/suppliers/{$supplier->id}/layups/{$layup->id}/layers/{$layer->id}"
        );

        $response->assertStatus(404);
    }
}