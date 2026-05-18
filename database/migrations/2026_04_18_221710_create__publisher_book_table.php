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
       Schema::create('publisher_book', function (Blueprint $table) {
    $table->date('publish_date')->nullable();
    $table->string('edition', 255)->nullable();
    $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
    $table->foreignId('publisher_id')->constrained('publishers')->restrictOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publisher_book');
    }
};
