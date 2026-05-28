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
use Database\Seeders\RecommendationSystemSeeder; // 🔥 تم استيراد سيدر نظام التوصية هنا

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // استدعاء جميع الملفات بالترتيب الصحيح الصارم
        $this->call([
            RoleSeeder::class,         
            PermissionSeeder::class,   
            HallSeeder::class,          
            AuthorSeeder::class,       
            CategorySeeder::class,     
            FairEditionSeeder::class, 
            PublisherSeeder::class,  
            FairEditionPublisherSeeder::class,  
            UserSeeder::class, // يحتوي أصلاً على إنشاء المدير والناشر والمستخدم
            BoothSeeder::class,        
            BookSeeder::class,    
            EventSeeder::class,    
            FavoriteSeeder::class, 
            RecommendationSystemSeeder::class, // 🔥 تم وضعه بالآخر ليعتمد على نجاح كل ما سبق
        ]);

        // تم حذف كود User::create من هنا لأنه موجود بالفعل داخل UserSeeder
    }
}