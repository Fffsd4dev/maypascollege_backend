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
        Schema::create('course', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('excerpt', 320);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('featured_image_path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course');
    }
};
