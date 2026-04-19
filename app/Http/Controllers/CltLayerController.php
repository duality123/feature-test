<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Supplier;
use App\Models\CltLayup;
use App\Models\CltLayer;
use App\Services\Contracts\CltLayerServiceInterface;

class CltLayerController extends Controller
{
    public function __construct(
        private CltLayerServiceInterface $service
    ) {}

    public function index(Request $request, Supplier $supplier, CltLayup $layup): JsonResponse
    {
        abort_unless($layup->supplier_id === $supplier->id, 404);

        $validated = $request->validate([
            'page'  => ['sometimes','integer','min:1'],
            'limit' => ['sometimes','integer','min:1','max:100'],
        ]);

        $page  = $validated['page'] ?? 1;
        $limit = $validated['limit'] ?? 10;

        $layers = $this->service->getPaginated($layup, $page, $limit);

        return response()->json($layers, 201);
    }


    public function store(Request $request, Supplier $supplier, CltLayup $layup): JsonResponse
    {
        abort_unless($layup->supplier_id === $supplier->id, 404);

        $validated = $request->validate([
            'layer_order' => ['required','integer','min:1'],
            'thickness'   => ['required','numeric','min:0'],
            'width'       => ['required','numeric','min:0'],
            'angle'       => ['required','numeric','min:0','max:180'],
        ]);

        $layer = $this->service->createForLayup($layup, $validated);

        return response()->json($layer, 200);
    }


    public function show(Supplier $supplier, CltLayup $layup, CltLayer $layer): JsonResponse
    {
        abort_unless(
            $layup->supplier_id === $supplier->id &&
            $layer->layup_id === $layup->id,
            404
        );

        $layer = $this->service->findWithRelations($layer);

        return response()->json($layer, 200);
    }


    public function update(
        Request $request,
        Supplier $supplier,
        CltLayup $layup,
        CltLayer $layer
    ): JsonResponse {
        abort_unless(
            $layup->supplier_id === $supplier->id &&
            $layer->layup_id === $layup->id,
            404
        );

        $validated = $request->validate([
            'layer_order' => ['sometimes','integer','min:1'],
            'thickness'   => ['sometimes','numeric','min:0'],
            'width'       => ['sometimes','numeric','min:0'],
            'angle'       => ['sometimes','numeric','min:0','max:180'],
        ]);

        $layer = $this->service->update($layer, $validated);

        return response()->json($layer, 201);
    }

 
    public function destroy(
        Supplier $supplier,
        CltLayup $layup,
        CltLayer $layer
    ): JsonResponse {
        abort_unless(
            $layup->supplier_id === $supplier->id &&
            $layer->layup_id === $layup->id,
            404
        );

        $this->service->delete($layer);
        
        return response()->json(null, 204);
    }
}
