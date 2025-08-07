<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@ztravel.com',
            'password' => Hash::make('superadmin1'),
            'role' => 'super_admin',
        ]);

        // Admin
        User::create([
            'name' => 'Pemilik Mobil',
            'email' => 'admin@ztravel.com',
            'password' => Hash::make('admin1'),
            'role' => 'admin',
        ]);
    }
}
