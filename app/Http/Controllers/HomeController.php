<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Path;
use App\Models\UserProgress;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    private function parseYouTubeDuration($duration)
    {
        if (!$duration) return 0;

        try {
            $interval = new \DateInterval($duration);
            $seconds = ($interval->h * 3600) + ($interval->i * 60) + $interval->s;
            return (int) floor($seconds / 60);
        } catch (\Exception $e) {
            return 0;
        }
    }

public function index()
{
    $courses = Course::with(['youtubeVideo', 'quiz.questions'])->get();
    $paths = Path::with(['courses.youtubeVideo', 'courses.quiz.questions', 'quiz.questions'])->get();

    $items = collect();

    foreach ($courses as $course) {
        $videoDuration = $this->parseYouTubeDuration($course->youtubeVideo->duration ?? null);
        $quizQuestions = $course->quiz?->questions?->count() ?? 0;
        $quizTime = $quizQuestions * 5;

        $items->push((object)[
            'id' => $course->id,
            'title' => $course->title,
            'description' => $course->description,
            'type' => 'course',
            'estimated' => $videoDuration + $quizTime
        ]);
    }

    foreach ($paths as $path) {
        $videoDuration = $path->courses->sum(function ($c) {
            return $this->parseYouTubeDuration($c->youtubeVideo->duration ?? null);
        });

        $courseQuizTime = $path->courses->sum(function ($c) {
            return ($c->quiz?->questions?->count() ?? 0) * 5;
        });

        $pathQuizTime = ($path->quiz?->questions?->count() ?? 0) * 5;

        $totalEstimated = $videoDuration + $courseQuizTime + $pathQuizTime;

        $items->push((object)[
            'id' => $path->id,
            'title' => $path->title,
            'description' => $path->description,
            'type' => 'path',
            'estimated' => $totalEstimated
        ]);
    }

// ========================== PROGRESS ITEMS ==========================
$progressItems = collect();
if (Auth::check()) {
    $progressRecords = UserProgress::where('user_id', Auth::id())->get();

    // Simpan path yang sudah ditambahkan agar tidak duplikat
    $addedPaths = [];

    foreach ($progressRecords as $progress) {

        // Jika path
        if ($progress->path_id && $progress->course_id) {
            // Pastikan path belum ditambahkan
            if (!in_array($progress->path_id, $addedPaths)) {
                $path = Path::find($progress->path_id);
                if ($path) {
                    // Ambil first course yang belum selesai di path
                    $courseProgress = $progressRecords
                        ->where('path_id', $path->id)
                        ->where('quiz_completed', false)
                        ->first();

                    if ($courseProgress) {
                        $course = Course::find($courseProgress->course_id);
                        $videoDuration = $this->parseYouTubeDuration($course->youtubeVideo->duration ?? null);
                        $quizQuestions = $course->quiz?->questions?->count() ?? 0;
                        $quizTime = $quizQuestions * 5;

                        $route = route('path.course.watch', [$path->id, $course->id]);
                        if ($courseProgress->quiz_completed) {
                            $route = route('path.course.completed', [$path->id, $course->id]);
                        } elseif (!$courseProgress->video_completed) {
                            $route = route('path.course.watch', [$path->id, $course->id]);
                        } else {
                            $route = route('path.course.quiz', [$path->id, $course->id]);
                        }

                        $progressItems->push((object)[
                            'id' => $path->id,
                            'title' => $path->title,
                            'description' => $path->description,
                            'type' => 'path',
                            'estimated' => $videoDuration + $quizTime,
                            'route' => $route,
                            'completed' => false
                        ]);

                        $addedPaths[] = $path->id;
                    }
                }
            }
        }

        // Course biasa (tanpa path)
        if ($progress->course_id && !$progress->path_id) {
            if (!$progress->quiz_completed || !$progress->video_completed) {
                $course = Course::find($progress->course_id);
                $videoDuration = $this->parseYouTubeDuration($course->youtubeVideo->duration ?? null);
                $quizQuestions = $course->quiz?->questions?->count() ?? 0;
                $quizTime = $quizQuestions * 5;

                $route = route('course.watch', $course->id);
                if ($progress->quiz_completed) {
                    $route = route('course.completed', $course->id);
                } elseif (!$progress->video_completed) {
                    $route = route('course.watch', $course->id);
                } else {
                    $route = route('course.quiz', $course->id);
                }

                $progressItems->push((object)[
                    'id' => $course->id,
                    'title' => $course->title,
                    'description' => $course->description,
                    'type' => 'course',
                    'estimated' => $videoDuration + $quizTime,
                    'route' => $route,
                    'completed' => false
                ]);
            }
        }
    }
}



    return view('home', compact('items', 'progressItems'));
}

}
