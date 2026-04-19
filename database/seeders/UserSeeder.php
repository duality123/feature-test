<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'samba@test.com'],
            [
                'name' => 'samba',
                'password' => bcrypt('12345'),
            ]
        );
    }
}
