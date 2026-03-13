<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\PathController;
use App\Http\Controllers\Admin\YouTubeController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomeDetailController;
use App\Http\Controllers\UserProgressController;
use App\Http\Controllers\HomeCourseController;
use App\Http\Controllers\HomePathController;
use App\Http\Controllers\ChatbotController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/courses', [HomeCourseController::class, 'index'])->name('courses.index');
Route::get('/paths', [HomePathController::class, 'index'])->name('paths.index');

Route::get('/detail/{type}/{id}', [HomeDetailController::class, 'show'])
    ->name('home.detail')
    ->where(['type' => 'course|path', 'id' => '[0-9]+']);

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', UserController::class);
        Route::resource('courses', CourseController::class);
        Route::resource('paths', PathController::class);
        Route::resource('quiz', QuizController::class);

        Route::resource('youtube', YouTubeController::class)->except(['show']);
        Route::post('/youtube/fetch-metadata', [YouTubeController::class, 'fetchChannelVideos'])
            ->name('youtube.fetchMetadata');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER (DILINDUNGI)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /* =======================
       COURSE
    ======================= */

    Route::get('/course/{id}/watch', function ($id) {
        return app(HomeDetailController::class)->watch($id);
    })->name('course.watch');

    Route::get('/course/{id}/quiz', function ($id) {
        $progress = \App\Models\UserProgress::where([
            'user_id' => auth()->id(),
            'course_id' => $id,
        ])->first();

        if (!$progress || !$progress->video_completed) {
            return redirect()
                ->route('home.detail', ['type' => 'course', 'id' => $id])
                ->with('error', 'Anda harus menyelesaikan video terlebih dahulu.');
        }

        return app(HomeDetailController::class)->takeQuiz($id);
    })->name('course.quiz');

    Route::post('/progress/course/{id}/video', [UserProgressController::class, 'completeVideo'])
        ->name('progress.course.video');

    Route::post('/progress/course/{id}/quiz', [UserProgressController::class, 'submitCourseQuiz'])
        ->name('progress.course.quiz');

    Route::post('/progress/course/{id}/quiz/reset', [UserProgressController::class, 'resetCourseQuiz'])
        ->name('progress.course.quiz.reset');

Route::get('/course/{id}/completed', function ($id) {

    $progress = \App\Models\UserProgress::where([
        'user_id'   => auth()->id(),
        'course_id'=> $id,
    ])->first();

    if (
        !$progress ||
        !$progress->video_completed ||
        !$progress->quiz_completed
    ) {
        return redirect()
            ->route('home.detail', ['type' => 'course', 'id' => $id])
            ->with('error', 'Anda belum menyelesaikan course ini.');
    }

    $course = \App\Models\Course::findOrFail($id);

    $recommendedCourses = \App\Models\Course::where('id', '!=', $course->id)
        ->latest()
        ->limit(3)
        ->get();

    $recommendedPaths = \App\Models\Path::latest()
        ->limit(3)
        ->get();

    return view('course.completed', compact(
        'course',
        'recommendedCourses',
        'recommendedPaths'
    ));

})->name('course.completed');



    /* =======================
       PATH → COURSE
    ======================= */

    Route::get('/path/{path}/course/{course}/watch', function ($path, $course) {
        return app(HomeDetailController::class)->watchFromPath($path, $course);
    })->name('path.course.watch');

    Route::get('/path/{path}/course/{course}/quiz', function ($path, $course) {
    $progress = \App\Models\UserProgress::where([
        'user_id' => auth()->id(),
        'course_id' => $course,
        'path_id' => $path,
    ])->first();

    if (!$progress || !$progress->video_completed) {
        return redirect()
            ->route('home.detail', ['type' => 'path', 'id' => $path])
            ->with('error', 'Anda harus menyelesaikan video terlebih dahulu.');
    }

    return app(HomeDetailController::class)->quizFromPath($path, $course);
})->name('path.course.quiz');


    Route::post('/progress/path/{path}/course/{course}/video',
        [UserProgressController::class, 'completePathCourseVideo']
    )->name('progress.path.course.video');

    Route::post('/progress/path/{path}/course/{course}/quiz',
        [UserProgressController::class, 'submitPathCourseQuiz']
    )->name('progress.path.course.quiz');

    Route::post('/progress/path/{path}/course/{course}/quiz/reset',
        [UserProgressController::class, 'resetPathCourseQuiz']
    )->name('progress.path.course.quiz.reset');
Route::get('/path/{path}/course/{course}/completed', function ($path, $course) {

    $progress = \App\Models\UserProgress::where([
        'user_id'   => auth()->id(),
        'course_id'=> $course,
        'path_id'  => $path,
    ])->first();

    if (
        !$progress ||
        !$progress->video_completed ||
        !$progress->quiz_completed
    ) {
        return redirect()
            ->route('home.detail', ['type' => 'path', 'id' => $path])
            ->with('error', 'Course ini belum diselesaikan.');
    }

    $courseModel = \App\Models\Course::findOrFail($course);
    $pathModel   = \App\Models\Path::findOrFail($path);

    $recommendedCourses = \App\Models\Course::where('id', '!=', $courseModel->id)
        ->latest()
        ->limit(3)
        ->get();

    $recommendedPaths = \App\Models\Path::where('id', '!=', $pathModel->id)
        ->latest()
        ->limit(3)
        ->get();

    return view('course.completed', [
        'course'              => $courseModel,
        'path'                => $pathModel,
        'recommendedCourses'  => $recommendedCourses,
        'recommendedPaths'    => $recommendedPaths,
    ]);

})->name('path.course.completed');


    /* =======================
       PATH QUIZ (FULL PATH)
    ======================= */

    Route::get('/path/{path}/quiz', function ($path) {
        $progress = \App\Models\UserProgress::where([
            'user_id' => auth()->id(),
            'path_id' => $path,
        ])->first();

        if (!$progress) {
            return redirect()
                ->route('home.detail', ['type' => 'path', 'id' => $path])
                ->with('error', 'Anda belum memulai path ini.');
        }

        return app(HomeDetailController::class)->takePathQuiz($path);
    })->name('path.quiz');

    Route::post('/progress/path/{id}/quiz',
        [UserProgressController::class, 'completePathQuiz']
    )->name('progress.path.quiz');

    /* =======================
       PROGRESS API
    ======================= */

    Route::get('/progress/{type}/{id}',
        [UserProgressController::class, 'getProgress']
    );

    // Reset Course & Hapus Progress
Route::post('/progress/course/{id}/reset', function ($id) {
    \App\Models\UserProgress::where([
        'user_id'   => auth()->id(),
        'course_id'=> $id,
    ])->delete();

    return redirect()->route('home.detail', ['type' => 'course', 'id' => $id]);
})->name('progress.course.reset');

Route::post('/progress/path/{path}/course/{course}/reset', function ($path, $course) {
    \App\Models\UserProgress::where([
        'user_id'   => auth()->id(),
        'course_id'=> $course,
        'path_id'  => $path,
    ])->delete();

    return redirect()->route('home.detail', ['type' => 'path', 'id' => $path]);
})->name('progress.path.course.reset');

});

Route::post('/chatbot', [ChatbotController::class, 'chat'])->name('chatbot');

Route::get('/chatbot/history', [ChatbotController::class, 'history'])
    ->name('chatbot.history');