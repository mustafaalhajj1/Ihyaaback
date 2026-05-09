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
    Schema::create('halls', function (Blueprint $table) {
        $table->id(); // هذا سينشئ عمود اسمه id تلقائياً وهو المطلوب للربط
        $table->string('Location_description', 255);
        $table->string('name', 255);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halls');
    }
};
