<?php

namespace App\Services;

use Throwable;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Services\Contracts\SupplierServiceInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Utils\JsonFileHandler;
class SupplierService implements SupplierServiceInterface
{
    
    public function getPaginated(
        int $page = 1,
        int $limit = 10,
        ?string $search = null
    ): LengthAwarePaginator {
        return Supplier::query()
            ->select(['id', 'name', 'created_at', 'updated_at'])
            ->withCount('layups')
            ->when($search, fn ($q) =>
                $q->where('name', 'like', "%{$search}%")
            )
            ->orderByDesc('updated_at')
            ->paginate($limit, ['*'], 'page', $page);
    }

    public function find(Supplier $supplier): Supplier
    {
        return $supplier;
    }

    public function findWithRelations(Supplier $supplier): Supplier
    {
        return $supplier->load('layups.layers');
    }

    public function create(array $data): Supplier
    {
        try {
            DB::beginTransaction();

            $supplier = Supplier::create($data);

            DB::commit();
            return $supplier;

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Supplier $supplier, array $data): Supplier
    {
        try {
            DB::beginTransaction();

            $supplier->update($data);

            DB::commit();
            return $supplier;

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(Supplier $supplier): void
    {
        try {
            DB::beginTransaction();

            $supplier->delete();

            DB::commit();

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function import($file): array
    {
        return DB::transaction(function () use ($file) {

            $jsonFileHandler = new JsonFileHandler();

            $data = $jsonFileHandler->parseFile($file);

            $supplier = Supplier::firstOrCreate([
                'name' => $data['name'],
            ]);

            $supplier->load('layups.layers');

            $conflicts = [];

            foreach ($data['layups'] ?? [] as $layupData) {

                $layup = $jsonFileHandler->resolveLayup($supplier, $layupData);

                foreach ($layupData['layers'] ?? [] as $layerData) {

                    $conflict = $jsonFileHandler->handleLayer($layup, $layerData);

                    if ($conflict) {
                        $conflicts[] = $conflict;
                    }
                }
            }

            return [
                'supplier' => $supplier->load('layups.layers'),
                'conflicts' => $conflicts
            ];
        });
    }

    public function export(Supplier $supplier): StreamedResponse
    {
        $supplier->load('layups.layers');

        $data = [
            'id' => $supplier->id,
            'name' => $supplier->name,
            'created_at' => $supplier->created_at,
            "updated_at" => $supplier->updated_at,
            'layups' => $supplier->layups->map(function ($layup) {
                return [
                    'id' => $layup->id,
                    'name' => $layup->name,
                    'created_at' => $layup->created_at,
                    "updated_at" => $layup->updated_at,
                    'layers' => $layup->layers->map(function ($layer) {
                        return [
                            'id' => $layer->id,
                            "layup_id"=> $layer->layup_id,
                            'layer_order' => $layer->layer_order,
                            'thickness' => $layer->thickness,
                            'angle' => $layer->angle,
                            'width' => $layer->width,
                            'created_at' => $layer->created_at,
                            "updated_at" => $layer->updated_at,
                        ];
                    })->values(),
                ];
            })->values(),
        ];

        $fileName = 'supplier_' . $supplier->id . '.json';

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT);
        }, $fileName, [
            'Content-Type' => 'application/json',
        ]);
    }
}


