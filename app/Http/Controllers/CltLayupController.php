<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Supplier;
use App\Models\CltLayup;
use App\Services\Contracts\CltLayupServiceInterface;

class CltLayupController extends Controller
{
    public function __construct(
        private CltLayupServiceInterface $service
    ) {}

    public function index(Request $request, Supplier $supplier): JsonResponse
    {
        $validated = $request->validate([
            'page'  => ['sometimes','integer','min:1'],
            'limit' => ['sometimes','integer','min:1','max:100'],
        ]);

        $page  = $validated['page'] ?? 1;
        $limit = $validated['limit'] ?? 10;

        $layups = $this->service->getPaginated($supplier, $page, $limit);

        return response()->json($layups);
    }


    public function store(Request $request, Supplier $supplier): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
        ]);

        $layup = $this->service->createForSupplier($supplier, $validated);

        return response()->json($layup, 200);
    }

    public function show(Supplier $supplier, CltLayup $layup): JsonResponse
    {
        abort_unless($layup->supplier_id === $supplier->id, 404);

        $layup = $this->service->findWithRelations($layup);

        return response()->json($layup, 200);
    }

    public function update(Request $request, Supplier $supplier, CltLayup $layup): JsonResponse
    {
        abort_unless($layup->supplier_id === $supplier->id, 404);

        $validated = $request->validate([
            'name' => ['required','string','max:255'],
        ]);

        $layup = $this->service->update($layup, $validated);

        return response()->json($layup, 201);
    }

    public function destroy(Supplier $supplier, CltLayup $layup): JsonResponse
    {
        abort_unless($layup->supplier_id === $supplier->id, 404);

        $this->service->delete($layup);

        return response()->json(null, 204);
    }
}
