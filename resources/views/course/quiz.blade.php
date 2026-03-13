@extends('layouts.app')

@section('title', ($course ? $course->title : ($path ? $path->title : 'Quiz')) . ' - Quiz')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">

    {{-- Back --}}
    <a href="{{ $path
        ? route('home.detail', ['type' => 'path', 'id' => $path->id])
        : route('home.detail', ['type' => 'course', 'id' => $course->id ?? 0])
    }}"
       class="inline-flex items-center text-sm text-gray-600 hover:text-yellow-600 mb-4">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Detail
    </a>

    <h1 class="text-2xl font-bold mb-6">
        {{ $course ? $course->title : ($path ? $path->title : 'Quiz') }} - Quiz
    </h1>

    @php
        $score      = $progress->quiz_score ?? null;
        $attempts   = $progress->quiz_attempts ?? 0;
        $completed  = $progress->quiz_completed ?? false;
        $passed     = $score !== null && $score >= 50;
        $canRetry   = $attempts < ($maxAttempts ?? 2);

        // Tentukan quiz yang digunakan
        $quiz = $course->quiz ?? ($path->quiz ?? null);
    @endphp

    {{-- HASIL QUIZ --}}
    @if($completed)
        <div class="mb-8 p-6 bg-white shadow rounded-xl text-center">
            <h2 class="text-xl font-bold mb-2">Hasil Quiz Terakhir</h2>
            <p class="text-4xl font-bold mb-3 {{ $passed ? 'text-green-600' : 'text-red-600' }}">
                {{ $score ?? 0 }}
            </p>
            <p class="text-gray-600 mb-4">
                Attempt {{ $attempts }} dari {{ $maxAttempts ?? 2 }}
            </p>

            @if(!$passed)
                <p class="text-red-600 font-medium mb-6">
                    Nilai belum mencukupi untuk melanjutkan ke tahap berikutnya.
                </p>
            @endif

            <div class="flex justify-center gap-4 flex-wrap">
                {{-- NEXT --}}
                @if($passed)
                    <a href="{{ $path
                        ? route('path.course.completed', [$path->id, $course->id ?? 0])
                        : route('course.completed', $course->id ?? 0)
                    }}"
                       class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl">
                        Berikutnya
                    </a>
                @endif

                {{-- RETAKE --}}
                @if($canRetry)
                    <form action="{{ $path
                        ? route('progress.path.course.quiz.reset', [$path->id, $course->id ?? 0])
                        : route('progress.course.quiz.reset', $course->id ?? 0)
                    }}" method="POST">
                        @csrf
                        <button type="submit" class="px-6 py-3 bg-yellow-600 hover:bg-yellow-700 text-white rounded-xl">
                            Ulangi Quiz
                        </button>
                    </form>
                @endif

                {{-- RESET COURSE --}}
                @if(!$passed && !$canRetry)
                    <form action="{{ $path
                        ? route('progress.path.course.reset', [$path->id, $course->id ?? 0])
                        : route('progress.course.reset', $course->id ?? 0)
                    }}" method="POST">
                        @csrf
                        <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl">
                            Mulai Ulang Course
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif

    {{-- FORM QUIZ --}}
    @if(!$completed && $quiz && $quiz->questions && $quiz->questions->count())
        <form action="{{ $path
            ? route('progress.path.course.quiz', [$path->id, $course->id ?? 0])
            : route('progress.course.quiz', $course->id ?? 0)
        }}" method="POST">
            @csrf

            @foreach($quiz->questions as $q)
                <div class="mb-6 p-4 bg-white shadow rounded-xl">
                    <p class="font-semibold mb-3">{{ $q->question }}</p>

                    @if(is_array($q->options))
                        @foreach($q->options as $key => $opt)
                            <label class="flex items-start gap-2 mb-2">
                                <input type="radio" name="q{{ $q->id }}" value="{{ $key }}" required>
                                <span>{{ $opt['text'] ?? $opt }}</span>
                            </label>
                        @endforeach
                    @endif
                </div>
            @endforeach

            <button class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-xl">
                Submit Quiz
            </button>
        </form>
    @endif

</div>
@endsection
