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
            $table->string('location_description', 255);
            $table->foreignId('hall_id')->constrained('halls');
            $table->foreignId('fair_edition_id')->constrained('fair_editions');
            $table->foreignId('publisher_id')->constrained('publishers');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booths');
    }
};