<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('book_comments', function (Blueprint $table) {
            $table->id();
            $table->string('content', 255);
            
            // 🔥 الحقل الجديد للردود: يشير إلى معرف التعليق الأصلي (الأب)
            // جعلناه nullable لأن التعليق العادي الأساسي لن يكون له أب
            $table->unsignedBigInteger('parent_id')->nullable();
            
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            
            // ربط المفتاح الأجنبي للحقل الجديد بنفس جدول التعليقات
            // في حال حذف التعليق الأساسي، سيتم حذف جميع الردود التابعة له تلقائياً (cascade)
            $table->foreign('parent_id')->references('id')->on('book_comments')->cascadeOnDelete();
            
            $table->timestamp('created_at')->useCurrent(); // تم تعديلها لتأخذ الوقت الحالي تلقائياً عند الإدخال
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_comments');
    }
};