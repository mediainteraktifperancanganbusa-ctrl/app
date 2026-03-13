<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        Quiz::create([
            'title' => 'Dasar Busana',
            'description' => 'Kuis tentang dasar-dasar pengetahuan busana.',
            'type' => 'path',
            'is_used' => true
        ]);

        Quiz::create([
            'title' => 'Sejarah Mode',
            'description' => 'Kuis mendalam tentang sejarah dunia fashion.',
            'type' => 'course',
            'is_used' => false
        ]);

        Quiz::create([
            'title' => 'Tekstil & Material',
            'description' => 'Kuis mengenai bahan dan material busana.',
            'type' => 'course',
            'is_used' => false
        ]);
    }
}
