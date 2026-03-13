<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::with('questions')->latest()->paginate(10);
        return view('admin.quiz.index', compact('quizzes'));
    }

    public function create()
    {
        return view('admin.quiz.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:path,course',
            'questions' => 'nullable|array',
            'questions.*.question' => 'sometimes|required|string',
            'questions.*.options' => 'sometimes|required|array|size:4',
            'questions.*.options.*.text' => 'sometimes|required|string',
            'questions.*.options.*.description' => 'nullable|string',
            'questions.*.answer' => 'sometimes|required|in:A,B,C,D',
        ]);

        $quiz = Quiz::create([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
        ]);

        if (!empty($request->questions)) {
            foreach ($request->questions as $q) {
                $quiz->questions()->create([
                    'question' => $q['question'],
                    'options' => $q['options'],
                    'answer' => $q['answer'],
                ]);
            }
        }

        return redirect()->route('admin.quiz.index')->with('success', 'Quiz berhasil ditambahkan');
    }

    public function edit(Quiz $quiz)
    {
        $quiz->load('questions');
        return view('admin.quiz.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:path,course',
            'questions' => 'nullable|array',
            'questions.*.question' => 'sometimes|required|string',
            'questions.*.options' => 'sometimes|required|array|size:4',
            'questions.*.options.*.text' => 'sometimes|required|string',
            'questions.*.options.*.description' => 'nullable|string',
            'questions.*.answer' => 'sometimes|required|in:A,B,C,D',
        ]);

        $quiz->update([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
        ]);

        $quiz->questions()->delete();

        if (!empty($request->questions)) {
            foreach ($request->questions as $q) {
                $quiz->questions()->create([
                    'question' => $q['question'],
                    'options' => $q['options'],
                    'answer' => $q['answer'],
                ]);
            }
        }

        return redirect()->route('admin.quiz.index')->with('success','Quiz berhasil diperbarui');
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return redirect()->route('admin.quiz.index')->with('success','Quiz berhasil dihapus');
    }
}
