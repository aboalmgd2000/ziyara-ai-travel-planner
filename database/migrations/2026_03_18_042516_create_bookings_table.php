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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // مين اللي حجز؟
        $table->foreignId('destination_id')->constrained()->onDelete('cascade'); // حجز فين؟
        $table->date('booking_date'); // ميعاد الرحلة
        $table->integer('guests_count')->default(1); // كام فرد؟
        $table->string('status')->default('pending'); // حالة الحجز (pending, confirmed, cancelled)
        $table->text('notes')->nullable(); // ملاحظات إضافية
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
