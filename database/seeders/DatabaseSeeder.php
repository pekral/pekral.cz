<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\UserModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        UserModel::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@pekral.test',
            'password' => Hash::make('password'),
        ]);

        UserModel::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}
