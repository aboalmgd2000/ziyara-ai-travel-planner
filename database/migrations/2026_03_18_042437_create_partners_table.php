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
        Schema::create('partners', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->enum('type', ['hotel', 'restaurant', 'guide']);
    $table->integer('bookings_count')->default(0);
    $table->enum('status', ['active', 'pending'])->default('pending');
    $table->string('icon')->default('🏨'); // عشان الإيموجي اللي في تصميمك
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
