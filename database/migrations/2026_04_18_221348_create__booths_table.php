<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booths', function (Blueprint $table) {
            $table->id();
            $table->string('booth_number', 50)->unique(); // رقم الجناح الفريد (مثل: A1, B5) للربط مع الصورة
            $table->string('location_description', 255);
            
            // حقول إحداثيات الصورة التفاعلية (اختياري ومتاح للفرونت إند)
            $table->decimal('x_coordinate', 8, 2)->nullable();
            $table->decimal('y_coordinate', 8, 2)->nullable();

            // العلاقات البرمجية المحمية
            $table->foreignId('hall_id')->constrained('halls')->onDelete('cascade');
            $table->foreignId('fair_edition_id')->constrained('fair_editions')->onDelete('cascade');
            
            // جعل الناشر nullable لأن الجناح قد يكون شاغراً وغير محجوز في البداية
            $table->foreignId('publisher_id')->nullable()->constrained('publishers')->onDelete('set null'); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booths');
    }
};