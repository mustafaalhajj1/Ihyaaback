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
    $table->timestamp('created_at');
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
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
