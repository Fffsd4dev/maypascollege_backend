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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            
            // Foreign keys
            $table->string('student_name'); 
            $table->unsignedBigInteger('course_id');

            // Testimonial details
            $table->text('content'); // The review text
            $table->tinyInteger('rating')->nullable(); // Rating (1–5), optional
            $table->boolean('is_approved')->default(false);
            $table->string('student_photo')->nullable(); 


            $table->timestamps();

            // Relationships (if you want to enforce DB-level constraints)
            $table->foreign('course_id')->references('id')->on('course')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
