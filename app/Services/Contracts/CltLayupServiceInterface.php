<?php

namespace App\Services\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use app\Models\CltLayup;
use app\Models\Supplier;

interface CltLayupServiceInterface
{
    public function getPaginated(
        Supplier $supplier,
        int $page,
        int $limit
    ): LengthAwarePaginator;

    public function createForSupplier(
        Supplier $supplier,
        array $data
    ): CltLayup;

    public function findWithRelations(
        CltLayup $layup
    ): CltLayup;

    public function update(
        CltLayup $layup,
        array $data
    ): CltLayup;

    public function delete(
        CltLayup $layup
    ): void;
}
