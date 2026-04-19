<?php

namespace app\Services\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use app\Models\CltLayer;
use app\Models\CltLayup;

interface CltLayerServiceInterface
{
    public function getPaginated(
        CltLayup $layup,
        int $page,
        int $limit
    ): LengthAwarePaginator;

    public function createForLayup(
        CltLayup $layup,
        array $data
    ): CltLayer;

    public function findWithRelations(
        CltLayer $layer
    ): CltLayer;

    public function update(
        CltLayer $layer,
        array $data
    ): CltLayer;

    public function delete(
        CltLayer $layer
    ): void;
}
