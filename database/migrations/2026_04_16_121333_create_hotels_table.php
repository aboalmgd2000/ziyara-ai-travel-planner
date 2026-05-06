<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('hotels', function (Blueprint $table) {
        $table->id();
        $table->foreignId('destination_id')->constrained()->onDelete('cascade'); // مربوط بالمدينة
        $table->string('name');
        $table->string('image')->nullable(); // صورة الفندق
        $table->integer('stars'); // عدد النجوم 3, 4, 5
        $table->string('tier_name'); // اسم الفئة مثلا: Standard, Premium
        $table->text('description'); // وصف الفندق
        $table->decimal('upgrade_price', 8, 2); // تكلفة الترقية للفندق ده (مثلا +150$)
        $table->json('features')->nullable(); // المميزات زي ["Free WiFi", "Pool"]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
