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
            ['email' => 'admin@ihyaa.com'],
            [
                'name' => 'المشرف العام',
                'password' => Hash::make('password123'),
                'role_id' => 1,
                'publisher_id' => null,
            ]
        );

        // 2. الناشر (Publisher) - دور رقم 2
        User::updateOrCreate(
            ['email' => 'publisher@ihyaa.com'],
            [
                'name' => 'دار النشر التجريبية',
                'password' => Hash::make('password123'),
                'role_id' => 2, 
                'publisher_id' => 2,
            ]
        );

        // 3. مستخدم عادي أول (أحمد) - دور رقم 3
        User::updateOrCreate(
            ['email' => 'user@ihyaa.com'],
            [
                'name' => 'أحمد المستخدم',
                'password' => Hash::make('password123'),
                'role_id' => 3,
                'publisher_id' => null,
            ]
        );

        // 4. مستخدم عادي ثانٍ (سامي) - دور رقم 3 (إضافة لنظام التوصية)
        User::updateOrCreate(
            ['email' => 'sami@ihyaa.com'],
            [
                'name' => 'سامي النجار',
                'password' => Hash::make('password123'),
                'role_id' => 3,
                'publisher_id' => null,
            ]
        );

        // 5. مستخدم عادي ثالث (عمر) - دور رقم 3 (إضافة لنظام التوصية)
        User::updateOrCreate(
            ['email' => 'omar@ihyaa.com'],
            [
                'name' => 'عمر الحمصي',
                'password' => Hash::make('password123'),
                'role_id' => 3,
                'publisher_id' => null,
            ]
        );
    }
}