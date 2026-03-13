<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Path;
use App\Models\UserProgress;

class HomeDetailController extends Controller
{
    private function parseYouTubeDuration($duration)
    {
        if (!$duration) return 0;

        try {
            $interval = new \DateInterval($duration);
            return ($interval->h * 60) + ($interval->i) + floor($interval->s / 60);
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function show($type, $id)
    {
        $userId = auth()->id();

        if ($type === 'course') {

    $course = Course::with(['youtubeVideo', 'quiz.questions'])->findOrFail($id);
    $path = null;

    // Hitung estimasi
    $videoDuration = $this->parseYouTubeDuration(
        $course->youtubeVideo->duration ?? null
    );
    $quizTime = ($course->quiz?->questions?->count() ?? 0) * 5;
    $estimated = $videoDuration + $quizTime;

    // Ambil progress user
    $progress = UserProgress::firstOrCreate([
    'user_id' => $userId,
    'course_id' => $course->id,
    'path_id' => null
]);


    $totalItems = 0;
    $completed = 0;

    if ($course->youtubeVideo) {
        $totalItems++;
        if ($progress?->video_completed) $completed++;
    }

    if ($course->quiz) {
        $totalItems++;
        if ($progress?->quiz_completed) $completed++;
    }

    $progressValue = $totalItems
        ? round(($completed / $totalItems) * 100)
        : 0;

    return view('home-detail.course', compact(
    'course',
    'path',
    'estimated',
    'progressValue',
    'completed',
    'totalItems',
    'videoDuration',
    'progress'
));

}


        /* ============================================================
        |   HALAMAN DETAIL PATH
        ============================================================ */
if ($type === 'path') {

    $path = Path::with([
        'courses.youtubeVideo',
        'courses.quiz.questions',
        'courses.quiz.questions',
        'courses.progress', // ← pastikan progress tiap course dimuat
        'quiz.questions'
    ])->findOrFail($id);

    $videoDuration = $path->courses->sum(
        fn($c) => $this->parseYouTubeDuration($c->youtubeVideo->duration ?? null)
    );

    $courseQuizTime = $path->courses->sum(
        fn($c) => ($c->quiz?->questions?->count() ?? 0) * 5
    );

    $pathQuizTime = ($path->quiz?->questions?->count() ?? 0) * 5;

    $estimated = $videoDuration + $courseQuizTime + $pathQuizTime;

    $totalItems = 0;
    $completed = 0;

    // Ambil progress tiap course
    foreach ($path->courses as $course) {
        $progress = UserProgress::firstOrCreate([
            'user_id' => $userId,
            'course_id' => $course->id,
            'path_id' => $path->id,
        ]);
        $course->progress = $progress; // kirim ke view

        if ($course->youtubeVideo) {
            $totalItems++;
            if ($progress->video_completed) $completed++;
        }

        if ($course->quiz) {
            $totalItems++;
            if ($progress->quiz_completed) $completed++;
        }
    }

    // Progress quiz path
    $userPathProgress = null;
    if ($path->quiz) {
        $totalItems++;
        $userPathProgress = UserProgress::firstOrCreate([
            'user_id' => $userId,
            'path_id' => $path->id
        ]);
        if ($userPathProgress->quiz_completed) $completed++;
    }

    $progressValue = $totalItems ? round(($completed / $totalItems) * 100) : 0;

    return view('home-detail.path', compact(
        'path', 'estimated', 'progressValue', 'completed', 'totalItems', 'userPathProgress'
    ));
}


        abort(404);
    }



public function watch($id)
{
    $course = Course::findOrFail($id);
    $path = null;

    $progress = UserProgress::firstOrCreate([
        'user_id'   => auth()->id(),
        'course_id' => $id,
            'path_id'   => null
    ]);

    return view('course.watch', compact('course', 'path', 'progress'));
}




public function takeQuiz($courseId)
{
    $course = Course::with('quiz.questions')->findOrFail($courseId);
    $path = null;

    $progress = UserProgress::firstOrCreate([
        'user_id'   => auth()->id(),
        'course_id' => $courseId,
        'path_id'   => null
    ])->fresh();

    $userAnswers = session('userAnswers', []);
    $maxAttempts = 2;

    return view('course.quiz', compact(
        'course', 'progress', 'userAnswers', 'maxAttempts', 'path'
    ));
}






public function watchFromPath($pathId, $courseId)
{
    $path = Path::findOrFail($pathId);
    $course = Course::findOrFail($courseId);

    $progress = UserProgress::firstOrCreate([
        'user_id'   => auth()->id(),
        'course_id' => $courseId,
        'path_id'   => $pathId,
    ]);

    return view('course.watch', compact('course', 'path', 'progress'));
}


public function quizFromPath($pathId, $courseId)
{
    $path = Path::findOrFail($pathId);
    $course = Course::with('quiz.questions')->findOrFail($courseId);

    $progress = UserProgress::firstOrCreate([
        'user_id'   => auth()->id(),
        'course_id' => $courseId,
        'path_id'   => $pathId
    ])->fresh();

    $userAnswers = session('userAnswers', []);
    $maxAttempts = 2;

    return view('course.quiz', compact(
        'course', 'progress', 'path', 'userAnswers', 'maxAttempts'
    ));
}





public function takePathQuiz($pathId)
{
    $path = Path::with('courses.quiz.questions', 'quiz.questions')->findOrFail($pathId);

    $course = null;

    $progress = UserProgress::firstOrCreate([
        'user_id' => auth()->id(),
        'path_id' => $pathId
    ]);

    $userAnswers = session('userAnswers', []);
    $maxAttempts = 2; 

    return view('course.quiz', compact('course', 'path', 'progress', 'userAnswers', 'maxAttempts'));
}




}
