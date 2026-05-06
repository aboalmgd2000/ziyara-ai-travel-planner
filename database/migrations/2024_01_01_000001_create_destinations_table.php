<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ar')->nullable(); // الاسم بالعربي
            $table->string('slug')->unique(); // للروابط: /destinations/luxor
            $table->text('description')->nullable();
            $table->string('location'); // مثلاً: Giza, Egypt
            $table->string('icon', 20)->nullable(); // إيموجي زي 🏺 أو 🐚
            $table->string('image')->nullable(); // مسار الصورة في الـ Storage
            
            // التصنيفات اللي اتفقنا عليها
            $table->enum('category', ['pharaonic','islamic','coptic','coastal','desert','modern']);
            
            // عشان نتحكم في ألوان الكروت في الـ CSS
            $table->string('color_theme')->default('sand'); 
            
            $table->decimal('rating', 3, 1)->default(0.0);
            $table->unsignedInteger('review_count')->default(0);
            $table->string('badge')->nullable(); // مثلاً "Top Rated"
            
            $table->boolean('is_featured')->default(false); // لو عاوز تظهره في الـ Hero
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};