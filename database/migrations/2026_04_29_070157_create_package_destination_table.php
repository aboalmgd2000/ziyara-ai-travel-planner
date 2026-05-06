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
        Schema::create('package_destination', function (Blueprint $table) {
    $table->id();
    $table->foreignId('package_id')->constrained()->onDelete('cascade');
    $table->foreignId('destination_id')->constrained()->onDelete('cascade');
    $table->integer('day_number'); // عشان نعرف الوجهة دي بتاعة اليوم الكام
    $table->text('description')->nullable(); // لو حابب وصف خاص باليوم ده في الرحلة دي
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_destination');
    }
};
