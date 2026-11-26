<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if (User::count() === 0) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@shoping.com',
                'phone' => '+91 98765 43210',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'provider' => 'local',
            ]);
        }
    }
}
