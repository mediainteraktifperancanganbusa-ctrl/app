<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Path;
use App\Models\Quiz;

class PathSeeder extends Seeder
{
    public function run(): void
    {
        Path::create([
            'title' => 'Fundamental Fashion Path',
            'description' => 'Jalur belajar untuk memahami dasar-dasar busana.',
            'quiz_id' => Quiz::where('title', 'Dasar Busana')->first()->id,
        ]);
    }
}
