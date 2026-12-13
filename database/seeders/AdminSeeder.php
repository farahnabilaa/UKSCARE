<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@ukscare.com',
            'password' => 'admin12345',
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petugas UKS',
            'email' => 'user@ukscare.com',
            'password' => 'user12345',
            'role' => 'user'
        ]);
    }
}