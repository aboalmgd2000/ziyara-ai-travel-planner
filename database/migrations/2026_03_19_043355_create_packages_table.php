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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('title');
               $table->string('category'); // pharaonic, beach, mixed, desert
            $table->string('duration');
              $table->decimal('price', 8, 2);
             $table->text('description');
           $table->string('image')->nullable();
            $table->json('highlights'); // هنخزن فيها الـ tags زي [Nile Cruise, Abu Simbel]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
