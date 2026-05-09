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
       Schema::create('book_category', function (Blueprint $table) {
    $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
    $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();  
    $table->boolean('Is_active');
    $table->string('English_Name', 255);
    $table->string('Arabic_Name', 255);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_category');
    }
};
