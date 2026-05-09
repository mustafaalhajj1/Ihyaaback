<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    $this->call([
        RoleSeeder::class,        // 1
        PermissionSeeder::class,  // 2
        HallSeeder::class,        // 3
        PublisherSeeder::class,   // 4
        AuthorSeeder::class,      // 5
        CategorySeeder::class,    // 6
        FairEditionSeeder::class, // 7
        UserSeeder::class,        // 8 (يعتمد على 1)
        BoothSeeder::class,       // 9 (يعتمد على 3, 4, 7)
        BookSeeder::class,        // 10 (يعتمد على 5, 6)
    ]);
}
}