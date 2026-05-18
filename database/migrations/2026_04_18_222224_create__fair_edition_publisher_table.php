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
      Schema::create('fair_edition_publisher', function (Blueprint $table) {
    $table->id();
    $table->foreignId('fair_edition_id')->constrained('fair_editions')->onDelete('cascade');
    $table->foreignId('publisher_id')->constrained('publishers')->onDelete('cascade');
    
    // اجعلي هذه الحقول قابلة لتكون فارغة (Nullable)
    $table->foreignId('booth_id')->nullable()->constrained('booths')->onDelete('set null');
    $table->string('booth_number')->nullable(); 
    $table->string('attachments')->nullable();
    $table->date('contractBooking_date')->nullable();
    
    $table->string('status', 20)->default('pending');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fair_edition_publisher');
    }
};
