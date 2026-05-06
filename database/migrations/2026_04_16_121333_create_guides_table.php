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
    Schema::create('guides', function (Blueprint $table) {
        $table->id();
        $table->foreignId('destination_id')->constrained()->onDelete('cascade'); // مربوط بالمدينة
        $table->string('name');
        $table->string('avatar')->nullable(); // صورة المرشد
        $table->decimal('rating', 3, 1)->default(5.0); // التقييم مثلا 4.8
        $table->integer('reviews_count')->default(0); // عدد التقييمات
        $table->string('title'); // مثلا: Senior Egyptologist
        $table->text('bio'); // نبذة عنه
        $table->decimal('daily_price', 8, 2); // سعره في اليوم
        $table->json('languages')->nullable(); // اللغات اللي بيتكلمها ["English", "French"]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guides');
    }
};
