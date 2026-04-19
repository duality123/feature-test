<?php

namespace App\Services\Contracts;

use App\Models\User;

interface LoginServiceInterface
{
    public function login(array $data): array;
}

