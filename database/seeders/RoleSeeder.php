<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
       public function run(): void
{
    \App\Models\Role::create(['role_name' => 'Admin', 'description' => 'مدير النظام كامل']);
    \App\Models\Role::create(['role_name' => 'Publisher', 'description' => 'دار نشر مشاركة']);
    \App\Models\Role::create(['role_name' => 'Visitor', 'description' => 'زائر عادي']);
}
}
