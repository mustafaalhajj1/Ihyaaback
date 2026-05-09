<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\User::create([
        'name' => 'المشرف العام',
        'email' => 'admin@ihyaa.com',
        'password' => bcrypt('password123'),
        'role_id' => 1, // Admin
    ]);
}
}
