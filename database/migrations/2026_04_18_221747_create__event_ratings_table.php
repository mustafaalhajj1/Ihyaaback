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
        Schema::create('event_ratings', function (Blueprint $table) {
    $table->id();
    $table->integer('rating_value');
    $table->timestamp('created_at');
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
   
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_ratings');
    }
};
