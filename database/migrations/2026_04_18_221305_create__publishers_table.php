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
        Schema::create('publishers', function (Blueprint $table) {
            $table->id();
            $table->string('arabic_name', 255); // اسم دار النشر بالعربي (إجباري للبحث بداخل الخريطة)
            $table->string('english_name', 255)->nullable(); // جعلناه nullable للمرونة
            $table->string('description', 500)->nullable(); // جعلناه nullable إذا لم يتوفر وصف فوراً
            $table->string('license_number', 100)->unique(); // فريد لحماية رقم الترخيص من التكرار
            $table->string('email', 255)->unique(); // فريد لمنع تكرار الحسابات
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publishers');
    }
};