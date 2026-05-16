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
        Schema::create('event_author', function (Blueprint $table) {
    $table->foreignId('event_id')->constrained('events');
    $table->foreignId('author_id')->constrained('authors');
    $table->timestamp('Participation_time');
    $table->enum('status', ['attended', 'declined', 'confirmed'])->default('confirmed');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_author');
    }
};
