<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\YouTubeVideo;
use App\Models\Quiz;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil video dari seeder baru
        $video1 = YouTubeVideo::where('youtube_id', 'v5twzIsz1xY')->first();
        $video2 = YouTubeVideo::where('youtube_id', '75yuQIj4SzI')->first();
        $video3 = YouTubeVideo::where('youtube_id', '0XMnTKTELBs')->first();

        // Ambil quiz
        $quiz1 = Quiz::where('title', 'Dasar Busana')->first();
        $quiz2 = Quiz::where('title', 'Sejarah Mode')->first();
        $quiz3 = Quiz::where('title', 'Tekstil & Material')->first();

        if (!$video1 || !$video2 || !$video3) {
            dump("❌ VIDEO TIDAK DITEMUKAN! Periksa YouTubeVideoSeeder.");
            return;
        }

        Course::create([
            'title' => 'Pengenalan Busana',
            'description' => 'Dasar-dasar pengetahuan busana.',
            'youtube_id' => $video1->id,
            'youtube_url' => 'https://www.youtube.com/watch?v=v5twzIsz1xY',
            'quiz_id' => $quiz1?->id,
        ]);

        Course::create([
            'title' => 'Sejarah Mode Dunia',
            'description' => 'Pembahasan era fashion dari masa ke masa.',
            'youtube_id' => $video2->id,
            'youtube_url' => 'https://www.youtube.com/watch?v=75yuQIj4SzI',
            'quiz_id' => $quiz2?->id,
        ]);

        Course::create([
            'title' => 'Mengenal Tekstil',
            'description' => 'Memahami bahan dan material busana.',
            'youtube_id' => $video3->id,
            'youtube_url' => 'https://www.youtube.com/watch?v=0XMnTKTELBs',
            'quiz_id' => $quiz3?->id,
        ]);
    }
}
