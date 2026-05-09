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
        Schema::create('user_publisher', function (Blueprint $table) {
    $table->foreignId('user_id')->constrained('users');
    $table->foreignId('publisher_id')->constrained('publishers');
    $table->date('Assignment_date');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_publisher');
    }
};
