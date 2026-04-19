<?php

namespace App\Services;

use Throwable;
use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Services\Contracts\CltLayerServiceInterface;

class CltLayerService implements CltLayerServiceInterface
{
    public function getPaginated(
        CltLayup $layup,
        int $page = 1,
        int $limit = 10,
    ): LengthAwarePaginator {
        return CltLayer::query()
            ->where('layup_id', $layup->id)
            ->select(['id','layer_order','thickness', "width","angle",'updated_at'])
            ->orderByDesc('updated_at')
            ->paginate($limit, ['*'], 'page', $page);
    }

    public function createForLayup(
        CltLayup $layup,
        array $data
    ): CltLayer {
        try {
            DB::beginTransaction();

            $layer = $layup->layers()->create([
                'layer_order' => $data['layer_order'],
                'thickness' => $data['thickness'],
                "width" => $data['width'],
                "angle" => $data['angle']
            ]);

            DB::commit();
            return $layer;

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function findWithRelations(CltLayer $layer): CltLayer
    {
        return $layer->load([
            'layup',
        ]);
    }

    public function update(
        CltLayer $layer,
        array $data
    ): CltLayer {
        try {
            DB::beginTransaction();

            $layer->update([
                'layer_order' => $data['layer_order'],
                'thickness' => $data['thickness'],
                "width" => $data['width'],
                "angle" => $data['angle']
            ]);

            DB::commit();
            return $layer;

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(CltLayer $layer): void
    {
        try {
            DB::beginTransaction();

            $layer->delete();

            DB::commit();

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
