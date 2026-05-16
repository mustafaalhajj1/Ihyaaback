<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // استدعاء جميع الملفات بالترتيب الصحيح
        $this->call([
            RoleSeeder::class,         
            PermissionSeeder::class,   
            HallSeeder::class,          
            AuthorSeeder::class,       
            CategorySeeder::class,     
            FairEditionSeeder::class, 
            PublisherSeeder::class,  
            FairEditionPublisherSeeder::class,  
            UserSeeder::class, // هذا الملف يحتوي أصلاً على إنشاء المدير والناشر والمستخدم
            BoothSeeder::class,        
            BookSeeder::class,    
            EventSeeder::class,    
            FavoriteSeeder::class, 
        ]);

        // تم حذف كود User::create من هنا لأنه موجود بالفعل داخل UserSeeder
    }
}