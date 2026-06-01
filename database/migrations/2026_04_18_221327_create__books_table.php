<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('description', 255);
            $table->integer('publication_year');
            $table->string('language', 255);
            $table->string('cover_image', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};