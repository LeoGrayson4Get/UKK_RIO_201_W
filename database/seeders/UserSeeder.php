<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'username' => 'admin2025',
            'password' => bcrypt('admin123'),
            'role' => 'Admin',
            'address' => 'Jl. Bandung',
        ]);

        User::create([
            'name' => 'Owner',
            'username' => 'owner2025',
            'password' => bcrypt('owner123'),
            'role' => 'Owner',
            'address' => 'Jl. Semarang',
        ]);
    }
}
