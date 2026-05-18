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
    // 1. المشرف العام (Admin)
    User::updateOrCreate(
        ['email' => 'admin@ihyaa.com'],
        [
            'name' => 'المشرف العام',
            'password' => Hash::make('password123'),
            'role_id' => 1,
            'publisher_id' => null, // الأدمن لا يتبع لدار نشر
        ]
    );

    // 2. الناشر (Publisher) - هذا هو الحساب الذي يجب أن تستخدميه في بوستمان
    User::updateOrCreate(
        ['email' => 'publisher@ihyaa.com'],
        [
            'name' => 'دار النشر التجريبية',
            'password' => Hash::make('password123'), // تأكدي أنكِ تكتبين password123 في بوستمان
            'role_id' => 2, 
            'publisher_id' => 2, // الربط الصحيح هنا!
        ]
    );

    // 3. مستخدم عادي (User)
    User::updateOrCreate(
        ['email' => 'user@ihyaa.com'],
        [
            'name' => 'أحمد المستخدم',
            'password' => Hash::make('password123'),
            'role_id' => 3,
            'publisher_id' => null, // المستخدم العادي لا يملك دار نشر
        ]
    );
}
}