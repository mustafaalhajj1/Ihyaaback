<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. المشرف العام (Admin) - دور رقم 1
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'المشرف العام',
                'password' => Hash::make('password123'),
                'role_id' => 1,
                'publisher_id' => null,
            ]
        );

        // 2. الناشر (Publisher) - دور رقم 2
        User::updateOrCreate(
            ['email' => 'fekr@gmail.com'],
            [
                'name' => 'دار الفكر ',
                'password' => Hash::make('password123'),
                'role_id' => 2, 
                'publisher_id' => 2,
            ]
        );

        // 3. مستخدم عادي أول (أحمد) - دور رقم 3
        User::updateOrCreate(
            ['email' => 'mustafa@gmail.com'],
            [
                'name' => 'mustafa',
                'password' => Hash::make('password123'),
                'role_id' => 3,
                'publisher_id' => null,
            ]
        );
    }
}