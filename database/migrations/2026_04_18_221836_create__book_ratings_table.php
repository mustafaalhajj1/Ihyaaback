<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_ratings', function (Blueprint $table) {
            $table->id();
            $table->integer('rating_value'); // اسم الحقل الخاص بك
            $table->timestamp('created_at')->useCurrent(); // يملأ الوقت الحالي تلقائياً
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();

            // ⚠️ الإضافة الحرجية هنا: منع تكرار تقييم المستخدم لنفس الكتاب
            $table->unique(['user_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_ratings');
    }
};