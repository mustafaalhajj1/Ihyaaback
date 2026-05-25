<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// استيراد اختياري مريح لمستعرض الأكواد لضمان عدم وجود Warnings
use Database\Seeders\RoleSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\HallSeeder;
use Database\Seeders\AuthorSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\FairEditionSeeder;
use Database\Seeders\PublisherSeeder;
use Database\Seeders\FairEditionPublisherSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\BoothSeeder;
use Database\Seeders\BookSeeder;
use Database\Seeders\EventSeeder;
use Database\Seeders\FavoriteSeeder;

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