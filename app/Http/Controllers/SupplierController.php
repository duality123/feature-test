<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Http\Controllers\Controller;
use App\Services\Contracts\SupplierServiceInterface;

class SupplierController extends Controller
{
    public function __construct(
        private SupplierServiceInterface $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'page'   => ['sometimes','integer','min:1'],
            'limit'  => ['sometimes','integer','min:1','max:100'],
            'search' => ['sometimes','string','max:255']
        ]);

        $suppliers = $this->service->getPaginated(
            $validated['page'] ?? 1,
            $validated['limit'] ?? 10,
            $validated['search'] ?? null
        );

        return response()->json($suppliers, 200);
    }

    public function show(Supplier $supplier): JsonResponse
    {
        return response()->json(
            $this->service->findWithRelations($supplier),
            200
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255']
        ]);
        $supplier = $this->service->create($validated);

        return response()->json($supplier, 201);
    }

    public function update(Request $request, Supplier $supplier): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255']
        ]);

        $supplier = $this->service->update($supplier, $validated);

        return response()->json($supplier, 201);
    }

    public function destroy(Supplier $supplier): JsonResponse
    {
        $this->service->delete($supplier);
        return response()->json(null, 204);
    }


    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:json'],
        ]);

        $result = $this->service->import($request->file('file'));
        $statusCode = 200;
        if(!empty($result["conflicts"])){
            $statusCode= 422;
        }
        return response()->json($result, $statusCode);
    }

    public function export(Supplier $supplier): StreamedResponse
    {
        return $this->service->export($supplier);
    }


}
