<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Path;
use App\Models\Course;

class PathCourseSeeder extends Seeder
{
    public function run(): void
    {
        $path = Path::first();
        $courses = Course::all();

        $order = 1;
        foreach ($courses as $course) {
            $path->courses()->attach($course->id, ['order' => $order]);
            $order++;
        }
    }
}
