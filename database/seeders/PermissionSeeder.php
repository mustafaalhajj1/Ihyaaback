<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $permissions = [
        ['permission_name' => 'add_book', 'description' => 'إضافة كتاب جديد'],
        ['permission_name' => 'edit_booth', 'description' => 'تعديل بيانات الجناح'],
        ['permission_name' => 'manage_users', 'description' => 'إدارة المستخدمين'],
    ];

    foreach ($permissions as $p) {
        \App\Models\Permission::create($p);
    }

    // ربط صلاحية "إضافة كتاب" بدور "المدير" (Admin) تلقائياً في الجدول الوسيط
    \Illuminate\Support\Facades\DB::table('role_permission')->insert([
        'role_id' => 1,
        'permission_id' => 1,
        'is_granted' => true,
        'granted_at' => now()
    ]);
}
}
