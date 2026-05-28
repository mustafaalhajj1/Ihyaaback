<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('description', 500);
            $table->date('date');
            $table->time('time');
            $table->string('hall_name', 255);
            $table->integer('num_of_seats');
            
            // إضافة حقل الـ Enum المخصص لنوع الفعالية
            $table->enum('type', [
                'سياسية',
                'تاريخية',
                'شعرية',
                'مسرح أطفال',
                'توقيع كتب',
                'متنوعة'
            ])->default('متنوعة');

            // العلاقات المحمية برمجياً مع ميزة الحذف المتتالي (Cascade) لمنع أخطاء السيرفر المستقبلية
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('fair_edition_id')->constrained('fair_editions')->onDelete('cascade');
            $table->foreignId('booth_id')->nullable()->constrained('booths')->onDelete('set null'); // إذا حُذف الجناح لا تُحذف الفعالية بل تصبح null
            $table->foreignId('hall_id')->constrained('halls')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};