<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@motorku.local'],
            [
                'name'       => 'Admin',
                'no_telepon' => '085795268224',
                'role'       => 'admin',
                'password'   => Hash::make('admin12345'), 
            ]
        );
    }
}
