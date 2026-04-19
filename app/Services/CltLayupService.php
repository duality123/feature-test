<?php

namespace App\Services;

use Throwable;
use App\Models\Supplier;
use App\Models\CltLayup;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Services\Contracts\CltLayupServiceInterface;

class CltLayupService implements CltLayupServiceInterface
{
    public function getPaginated(
        Supplier $supplier,
        int $page = 1,
        int $limit = 10,
    ): LengthAwarePaginator {
        return CltLayup::query()
            ->where('supplier_id', $supplier->id)
            ->select(['id', 'name', 'created_at'])
            ->withCount('layers')
            ->withSum('layers', 'thickness')
            ->orderByDesc('created_at')
            ->paginate($limit, ['*'], 'page', $page);
    }

    public function createForSupplier(
        Supplier $supplier,
        array $data
    ): CltLayup {
        try {
            DB::beginTransaction();

            $layup = $supplier->layups()->create([
                'name' => $data['name'],
            ]);

            DB::commit();
            return $layup;

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function findWithRelations(CltLayup $layup): CltLayup
    {
        return $layup->load('layers');
    }

    public function update(CltLayup $layup, array $data): CltLayup
    {
        try {
            DB::beginTransaction();

            $layup->update([
                'name' => $data['name'],
            ]);

            DB::commit();
            return $layup;

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(CltLayup $layup): void
    {
        try {
            DB::beginTransaction();

            $layup->delete();

            DB::commit();

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
