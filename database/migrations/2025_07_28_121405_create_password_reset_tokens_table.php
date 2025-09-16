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
        Schema::create('password_reset', function (Blueprint $table) {
            $table->id();
            $table->integer('otp'); // corrected `int` to `integer`
            $table->foreignId('user_id') // replaces bigInteget (which is invalid)
                  ->constrained('users') // assumes 'id' in users table
                  ->onDelete('cascade');
            $table->string('purpose')->default('password'); // 'password' or 'email'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset');
    }
};
