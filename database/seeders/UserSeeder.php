<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@arsip.test'],
            [
                'name' => 'Administrator',
                'password' => 'password123',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembaca@arsip.test'],
            [
                'name' => 'Pembaca',
                'password' => 'password123',
                'role' => 'pembaca',
            ]
        );
    }
}
