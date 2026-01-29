<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Stepani',
            'email' => 'admin@stepani.com', // Email login kamu
            'password' => Hash::make('password123'), // Password login kamu
        ]);
    }
}