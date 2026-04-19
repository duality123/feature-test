<?php

namespace Tests\Feature;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
use App\Models\User;
use App\Models\Supplier;

class SupplierRoutesTest extends TestCase
{
    protected function authenticate()
    {
        Gate::define('access-admin', fn () => true);
        $user = User::factory()->create();

        // bypass policy issues
        Sanctum::actingAs($user, ['*']);
        //Gate::define('access-admin', fn () => true);
        // optional: disable gate if needed
        //$this->withoutMiddleware('can:access-admin');
    }

    /** @test */
    public function test_unauthenticated_user_cannot_access_suppliers()
    {
        $this->getJson('/api/suppliers')
            ->assertStatus(401);
    }

    /** @test */
    public function test_authenticated_user_can_list_suppliers()
    {
        $this->authenticate();

        $response = $this->getJson('/api/suppliers');

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_create_supplier()
    {
        $this->authenticate();

        $response = $this->postJson('/api/suppliers', [
            'name' => 'Test Supplier'
        ]);

        $this->assertEquals(201, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_view_supplier()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $response = $this->getJson("/api/suppliers/{$supplier->id}");

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_authenticated_user_can_update_supplier()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $response = $this->putJson("/api/suppliers/{$supplier->id}", [
            'name' => 'Updated Name'
        ]);

        $this->assertEquals(201, $response->getStatusCode());
    }

    public function test_authenticated_user_can_delete_supplier()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $response = $this->deleteJson("/api/suppliers/{$supplier->id}");

        $this->assertEquals(204, $response->getStatusCode());
    }
    public function test_import_duplicate_user_can_resolve()
    {
        $this->authenticate();

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'suppliers.json',
            json_encode([
                "name" => "Supplier Apa Aja dahhh1234",
                "layups" => [
                    [
                        "name" => "Layup 12",
                        "layers" => [
                            [
                                "id" => 100,
                                "layer_order" => 9,
                                "width" => 9,
                                "angle" => 192,
                                "name" => "Layer A",
                                "thickness" => 0.5
                            ]
                        ]
                    ]
                ]
            ])
        );
        $response = $this->post('/api/suppliers/import', [
            'file' => $file
        ]);

        $fileConflict = \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'suppliers.json',
            json_encode([
                "name" => "Supplier Apa Aja dahhh1234",
                "layups" => [
                    [
                        "name" => "Layup 12",
                        "layers" => [
                            [
                                "id" => 100,
                                "layer_order" => 9,
                                "width" => 10,
                                "angle" => 192,
                                "name" => "Layer A",
                                "thickness" => 0.5
                            ]
                        ]
                    ]
                ]
            ])
        );
        $responseConflict = $this->post('/api/suppliers/import', [
            'file' => $fileConflict
        ]);


        $this->assertEquals(422, $responseConflict->getStatusCode());
    }

    /** @test */
    public function test_import_route_is_accessible()
    {
        $this->authenticate();

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'suppliers.json',
            json_encode([
                "name" => "Supplier Apa Aja dahhh1234",
                "layups" => [
                    [
                        "name" => "Layup 12",
                        "layers" => [
                            [
                                "id" => 100,
                                "layer_order" => 9,
                                "width" => 9,
                                "angle" => 192,
                                "name" => "Layer A",
                                "thickness" => 0.5
                            ]
                        ]
                    ]
                ]
            ])
        );
        $response = $this->post('/api/suppliers/import', [
            'file' => $file
        ]);

        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function test_export_route_is_accessible()
    {
        $this->authenticate();

        $supplier = Supplier::factory()->create();

        $response = $this->get("/api/suppliers/export/{$supplier->id}");

        $this->assertEquals(200, $response->getStatusCode());
    }
}