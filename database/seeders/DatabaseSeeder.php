<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Perpustakaan',
                'email' => 'admin@perpustakaan.local',
                'password' => Hash::make('admin123'),
            ]
        );

        $this->call([
            BookSeeder::class,
        ]);
    }
}