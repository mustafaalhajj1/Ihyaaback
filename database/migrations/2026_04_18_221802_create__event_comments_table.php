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
        Schema::create('event_comments', function (Blueprint $table) {
            $table->id();
            $table->string('content', 255);
            
            // 🔥 التعديل: إضافة حقل معرف التعليق الأب ليكون قابلاً للحفظ كـ null في حال كان تعليقاً أساسياً
            $table->unsignedBigInteger('parent_id')->nullable();
            
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            
            // 🔥 ربط المفتاح الأجنبي ذاتياً مع نفس الجدول لحماية ترابط البيانات عند الحذف المتتالي
            $table->foreign('parent_id')->references('id')->on('event_comments')->cascadeOnDelete();
            
            $table->timestamp('created_at')->useCurrent(); // تم تحسينها لتعطي الوقت الحالي تلقائياً بقاعدة البيانات
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_comments');
    }
};