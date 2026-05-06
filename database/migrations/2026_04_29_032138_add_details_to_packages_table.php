<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            // الوجهة الرئيسية (مثلاً: القاهرة والأقصر)
            $table->string('main_destination')->after('title')->nullable();
            
            // نقطة البداية والنهاية
            $table->string('start_location')->after('main_destination')->nullable();
            $table->string('end_location')->after('start_location')->nullable();
            
            // عدد الأيام (لو مش موجود عندك)
            if (!Schema::hasColumn('packages', 'duration')) {
                $table->integer('duration')->after('price')->default(1);
            }

            // أهم حقل: خطة الرحلة اليومية بتنسيق JSON
            $table->json('itinerary')->after('description')->nullable();
            
            // حقل لتمييز الرحلات في الصفحة الرئيسية
            $table->boolean('is_featured')->default(false)->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn([
                'main_destination', 
                'start_location', 
                'end_location', 
                'itinerary', 
                'is_featured'
            ]);
        });
    }
};