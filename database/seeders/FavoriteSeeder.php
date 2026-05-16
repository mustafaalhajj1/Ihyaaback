<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Favorite;
use App\Models\User;
use App\Models\Book;

class FavoriteSeeder extends Seeder
{
    public function run(): void
{
    // جلب المستخدمين (الأدمن، الناشر، والمستخدم العادي)
    $admin = User::whereHas('role', fn($q) => $q->where('role_name', 'admin'))->first();
    $publisher = User::whereHas('role', fn($q) => $q->where('role_name', 'publisher'))->first();
    $visitor = User::whereHas('role', fn($q) => $q->where('role_name', 'visitor'))->first();

    // جلب أول 3 كتب من الجدول
    $books = Book::take(3)->get();

    if ($books->count() >= 3) {
        // 1. الأدمن يفضل الكتاب الأول
        if ($admin) {
            Favorite::firstOrCreate(['user_id' => $admin->id, 'book_id' => $books[0]->id]);
        }

        // 2. الناشر يفضل الكتاب الثاني
        if ($publisher) {
            Favorite::firstOrCreate(['user_id' => $publisher->id, 'book_id' => $books[1]->id]);
        }

        // 3. الزائر يفضل الكتاب الثالث
        if ($visitor) {
            Favorite::firstOrCreate(['user_id' => $visitor->id, 'book_id' => $books[2]->id]);
        }
    }
}
}