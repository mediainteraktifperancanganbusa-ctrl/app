<?php

namespace App\Http\Controllers;

use App\Models\UserProgress;
use App\Models\Course;
use App\Models\Path;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProgressController extends Controller
{
    /**
     * Ambil atau buat progress record
     */
    private function getOrCreate($type, $id)
    {
        $userId = Auth::id();

        if ($type === 'course') {
            return UserProgress::firstOrCreate([
                'user_id'   => $userId,
                'course_id' => $id,
                'path_id'   => null
            ]);
        }

        if ($type === 'path') {
            return UserProgress::firstOrCreate([
                'user_id'   => $userId,
                'course_id' => null,
                'path_id'   => $id
            ]);
        }

        abort(404);
    }

    /* ======================
       VIDEO
    ====================== */

    public function completeVideo($courseId)
    {
        $progress = $this->getOrCreate('course', $courseId);

        $progress->update([
            'video_completed' => true
        ]);

        return redirect()->route('course.watch', $courseId);
    }

    public function completePathCourseVideo($pathId, $courseId)
    {
        $progress = UserProgress::firstOrCreate([
            'user_id'   => auth()->id(),
            'course_id' => $courseId,
            'path_id'   => $pathId
        ]);

        $progress->update([
            'video_completed' => true
        ]);

        return redirect()->route('path.course.watch', [$pathId, $courseId]);
    }

    /* ======================
       QUIZ COURSE
    ====================== */

    public function submitCourseQuiz(Request $request, $courseId)
    {
        $course = Course::with('quiz.questions')->findOrFail($courseId);

        $progress = UserProgress::firstOrCreate([
            'user_id'   => auth()->id(),
            'course_id' => $courseId,
            'path_id'   => null
        ]);

        $total   = $course->quiz->questions->count();
        $correct = 0;

        foreach ($course->quiz->questions as $q) {
            $answer = $request->input('q' . $q->id);

            if ($answer !== null && $answer === $q->answer) {
                $correct++;
            }
        }

        $score = round(($correct / max($total, 1)) * 100);

        // 🔴 FIX UTAMA: simpan NILAI TERAKHIR
        $progress->quiz_attempts  = ($progress->quiz_attempts ?? 0) + 1;
        $progress->quiz_score     = $score;
        $progress->quiz_completed = true;
        $progress->save();

        return redirect()->route('course.quiz', $courseId);
    }

    public function resetCourseQuiz($courseId)
    {
        $progress = UserProgress::where([
            'user_id'   => auth()->id(),
            'course_id' => $courseId,
            'path_id'   => null
        ])->first();

        if ($progress) {
            $progress->update([
                'quiz_completed' => false,
                'quiz_score'     => null,
            ]);
        }

        return redirect()->route('course.quiz', $courseId);
    }

    /* ======================
       QUIZ PATH → COURSE
    ====================== */

    public function submitPathCourseQuiz(Request $request, $pathId, $courseId)
    {
        $course = Course::with('quiz.questions')->findOrFail($courseId);

        $total   = $course->quiz->questions->count();
        $correct = 0;

        foreach ($course->quiz->questions as $q) {
            $answer = $request->input('q' . $q->id);

            if ($answer !== null && $answer === $q->answer) {
                $correct++;
            }
        }

        $score = round(($correct / max($total, 1)) * 100);

        $progress = UserProgress::firstOrCreate([
            'user_id'   => auth()->id(),
            'course_id' => $courseId,
            'path_id'   => $pathId
        ]);

        // 🔴 FIX UTAMA: simpan NILAI TERAKHIR
        $progress->quiz_attempts  = ($progress->quiz_attempts ?? 0) + 1;
        $progress->quiz_score     = $score;
        $progress->quiz_completed = true;
        $progress->save();

        return redirect()->route('path.course.quiz', [$pathId, $courseId]);
    }

    public function resetPathCourseQuiz($pathId, $courseId)
    {
        $progress = UserProgress::where([
            'user_id'   => auth()->id(),
            'course_id' => $courseId,
            'path_id'   => $pathId
        ])->first();

        if ($progress) {
            $progress->update([
                'quiz_completed' => false,
                'quiz_score'     => null,
            ]);
        }

        return redirect()->route('path.course.quiz', [$pathId, $courseId]);
    }

    /* ======================
       PATH QUIZ (LAIN)
    ====================== */

    public function completeCourseQuiz($courseId)
    {
        $progress = $this->getOrCreate('course', $courseId);

        $progress->update([
            'quiz_completed' => true
        ]);

        return response()->json([
            'success' => true,
            'percentage' => $progress->percentage
        ]);
    }

    public function completePathQuiz($pathId)
    {
        $progress = $this->getOrCreate('path', $pathId);

        $progress->update([
            'quiz_completed' => true
        ]);

        return response()->json([
            'success' => true,
            'percentage' => $progress->percentage
        ]);
    }

    public function getProgress($type, $id)
    {
        $progress = $this->getOrCreate($type, $id);

        return response()->json([
            'percentage' => $progress->percentage,
            'progress'   => $progress
        ]);
    }
}
