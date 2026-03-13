<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\YouTubeVideo;
use App\Models\Quiz;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['quiz', 'youtubeVideo'])->latest()->paginate(10);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $quizzes = Quiz::where('type', 'course')->get();
        $videos = YouTubeVideo::where('is_used', false)->get();
        return view('admin.courses.create', compact('videos', 'quizzes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'youtube_id' => 'required|exists:youtube_videos,id',
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        $quiz = Quiz::findOrFail($request->quiz_id);
        $quiz->update(['is_used' => true]);

        $video = YouTubeVideo::findOrFail($request->youtube_id);
        $video->update(['is_used' => true]);

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'youtube_id' => $video->id,
            'youtube_url' => 'https://www.youtube.com/watch?v=' . $video->youtube_id,
            'quiz_id' => $quiz->id,
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil dibuat.');
    }


    public function edit(Course $course)
    {
        $videos = YouTubeVideo::where('is_used', false)
            ->orWhere('id', $course->youtube_id)
            ->get();
        $quizzes = Quiz::where('type', 'course')
            ->where(function ($q) use ($course) {
                $q->where('is_used', false)
                ->orWhere('id', $course->quiz_id);
            })
            ->get();

        return view('admin.courses.edit', compact('course', 'quizzes', 'videos'));
    }

   public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'youtube_id' => 'required|exists:youtube_videos,id',
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        // Handle quiz
        if ($course->quiz_id != $request->quiz_id) {
            $course->quiz->update(['is_used' => false]);
            Quiz::findOrFail($request->quiz_id)->update(['is_used' => true]);
        }

        // Handle YouTube video
        if ($course->youtube_id != $request->youtube_id) {
            // reset video lama
            if ($course->youtubeVideo) {
                $course->youtubeVideo->update(['is_used' => false]);
            }
            // set video baru
            YouTubeVideo::findOrFail($request->youtube_id)->update(['is_used' => true]);
        }

        // Update course data
        $video = YouTubeVideo::findOrFail($request->youtube_id);

        $course->update([
            'title' => $request->title,
            'description' => $request->description,
            'youtube_id' => $video->id,
            'youtube_url' => 'https://www.youtube.com/watch?v=' . $video->youtube_id,
            'quiz_id' => $request->quiz_id,
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Course berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        if ($course->quiz) {
            $course->quiz->update(['is_used' => false]);
        }

        if ($course->youtubeVideo) {
            $course->youtubeVideo->update(['is_used' => false]);
        }

        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course berhasil dihapus.');
    }
}
