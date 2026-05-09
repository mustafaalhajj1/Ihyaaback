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
    $table->string('booth_number', 255);
    $table->date('contractBooking_date');
    $table->string('status', 255);
    $table->string('attachments', 255);
    $table->foreignId('booth_id')->constrained('booths');
    $table->foreignId('fair_edition_id')->constrained('fair_editions');
    $table->foreignId('publisher_id')->constrained('publishers');
   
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
