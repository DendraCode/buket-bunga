<?php

namespace Database\Seeders;

use App\Models\Bouquet;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@buket.test'],
            ['name' => 'Admin', 'password' => Hash::make('password123')]
        );

        Bouquet::firstOrCreate(['name' => 'Mawar Merah Klasik'], ['price' => 150000, 'stock' => 10]);
        Bouquet::firstOrCreate(['name' => 'Lily Putih'], ['price' => 200000, 'stock' => 5]);
    }
}
