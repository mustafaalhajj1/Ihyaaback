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
        Schema::create('halls', function (Blueprint $table) {
            $table->id(); // المعرف الفريد التلقائي (الأساسي للربط)
            $table->string('name', 255)->unique(); // اسم القاعة (فريد لمنع التكرار وسريع في البحث)
            $table->string('Location_description', 255); // وصف الموقع الكروكي للقاعة
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halls');
    }
};