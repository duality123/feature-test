<?php

namespace App\Services\Contracts;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use app\Models\Supplier;
use Illuminate\Http\UploadedFile;
interface SupplierServiceInterface
{
    public function getPaginated(
        int $page = 1,
        int $limit = 10,
        ?string $search = null
    ): LengthAwarePaginator;

    public function create(array $data): Supplier;

    public function find(Supplier $supplier): Supplier;

    public function findWithRelations(Supplier $supplier): Supplier;
    
    public function update(
        Supplier $supplier,
        array $data
    ): Supplier;

    public function delete(Supplier $supplier): void;
    public function import(UploadedFile $file): array;
    public function export(Supplier $supplier): StreamedResponse;
}

