<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publishers', function (Blueprint $table) {
            $table->id();
            $table->string('description', 500);
            $table->string('english_name', 255);
            $table->string('arabic_name', 255);
            $table->integer('license_number');
            $table->string('email', 255);
});
    }

    public function down(): void
    {
        Schema::dropIfExists('publishers');
    }
};