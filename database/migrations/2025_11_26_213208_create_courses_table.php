<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('youtube_id')->nullable();
            $table->string('youtube_url')->nullable();
            $table->unsignedBigInteger('quiz_id')->nullable();
            $table->timestamps();

            $table->foreign('youtube_id')->references('id')->on('youtube_videos')->nullOnDelete();
            $table->foreign('quiz_id')->references('id')->on('quizzes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
