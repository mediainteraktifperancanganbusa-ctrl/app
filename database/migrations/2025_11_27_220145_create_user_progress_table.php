<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Salah satu boleh dipakai, course atau path
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('path_id')->nullable()->constrained()->onDelete('cascade');

            // Status progress
            $table->boolean('video_completed')->default(false);
            $table->boolean('quiz_completed')->default(false);
            $table->unsignedTinyInteger('quiz_score')->nullable();
            $table->unsignedTinyInteger('quiz_attempts')->default(0);
            

            $table->timestamps();

            // User progress unik
            $table->unique(['user_id', 'course_id', 'path_id'], 'user_progress_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};
