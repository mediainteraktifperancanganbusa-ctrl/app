<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Path;
use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Http\Request;

class PathController extends Controller
{
    public function index()
    {
        $paths = Path::withCount('courses')->latest()->get();

        return view('admin.paths.index', compact('paths'));
    }

    public function create()
    {
        $usedCourseIds = \DB::table('path_course')->pluck('course_id')->toArray();

        $courses = Course::whereNotIn('id', $usedCourseIds)->get();

        $quizzes = Quiz::where('type', 'path')->get();

        return view('admin.paths.create', compact('courses', 'quizzes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'quiz_id'     => 'nullable|exists:quizzes,id',
            'courses'     => 'required|array|min:1',
            'courses.*'   => 'exists:courses,id',
        ]);

        $path = Path::create([
            'title'       => $request->title,
            'description' => $request->description,
            'quiz_id'     => $request->quiz_id,
        ]);

        foreach ($request->courses as $index => $courseId) {
            $path->courses()->attach($courseId, ['order' => $index + 1]);
        }

        return redirect()->route('admin.paths.index')
            ->with('success', 'Path berhasil dibuat.');
    }

    public function edit($id)
    {
        $path = Path::with('courses')->findOrFail($id);

        $usedCourseIds = \DB::table('path_course')
            ->where('path_id', '!=', $id)
            ->pluck('course_id')
            ->toArray();

        $courses = Course::whereNotIn('id', $usedCourseIds)->get();

        $quizzes = Quiz::where('type', 'path')->get();

        return view('admin.paths.edit', compact('path', 'courses', 'quizzes'));
    }

    public function update(Request $request, $id)
    {
        $path = Path::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'quiz_id'     => 'nullable|exists:quizzes,id',
            'courses'     => 'required|array|min:1',
            'courses.*'   => 'exists:courses,id',
        ]);

        $path->update([
            'title'       => $request->title,
            'description' => $request->description,
            'quiz_id'     => $request->quiz_id,
        ]);

        $path->courses()->detach();

        foreach ($request->courses as $index => $courseId) {
            $path->courses()->attach($courseId, ['order' => $index + 1]);
        }

        return redirect()->route('admin.paths.index')
            ->with('success', 'Path berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $path = Path::findOrFail($id);
        $path->delete();

        return redirect()->route('admin.paths.index')
            ->with('success', 'Path berhasil dihapus.');
    }
}
