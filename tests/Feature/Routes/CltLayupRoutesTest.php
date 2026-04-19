<?php

namespace Tests\Feature;

use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Models\Supplier;
use App\Models\CltLayup;

class CltLayupRoutesTest extends TestCase
{
    protected function authenticate()
    {
        //bypass Gate (safe for route testing)
        Gate::define('access-admin', fn () => true);

        $user = User::factory()->create();

        Sanctum::actingAs($user, ['*']);
    }

    /** @test */
    public function test_unauthenticated_user_cannot_access_layups()
    {
        $supplier = Supplier::factory()->create();

        $this->getJson("/api/suppliers/{$supplier->id}/layups")
            ->assertStatus(401);
    }

    /** @test */
    public function test_authenticated_user_can_list_layups()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $response = $this->getJson("/api/suppliers/{$supplier->id}/layups");

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_create_layup()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $response = $this->postJson("/api/suppliers/{$supplier->id}/layups", [
            'name' => 'Test Layup'
        ]);

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_view_layup()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id // ✅ important
        ]);

        $response = $this->getJson("/api/suppliers/{$supplier->id}/layups/{$layup->id}");

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_update_layup()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id // ✅ must match
        ]);

        $response = $this->putJson("/api/suppliers/{$supplier->id}/layups/{$layup->id}", [
            'name' => 'Updated Layup'
        ]);

        $this->assertEquals(201, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_delete_layup()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id // ✅ critical
        ]);

        $response = $this->deleteJson("/api/suppliers/{$supplier->id}/layups/{$layup->id}");

        $this->assertEquals(204, $response->getStatusCode());
    }

    /** @test */
    public function test_returns_404_if_layup_not_belongs_to_supplier()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();       // main supplier
        $otherSupplier = Supplier::factory()->create();  // different supplier

        $layup = CltLayup::factory()->create([
            'supplier_id' => $otherSupplier->id // ✅ valid but different
        ]);

        $response = $this->getJson("/api/suppliers/{$supplier->id}/layups/{$layup->id}");

        $response->assertStatus(404);
    }
}