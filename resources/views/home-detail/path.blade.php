@extends('layouts.app')

@section('title', $path->title)

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">

    {{-- HEADER --}}
    <div class="bg-white shadow-xl rounded-3xl p-8 mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-3">{{ $path->title }}</h1>
        <p class="text-gray-600 mb-4">{{ $path->description }}</p>

        {{-- Duration + Quiz Info --}}
        <div class="flex items-center gap-6 text-gray-700 mb-6">
            <span>Durasi Total: <b class="text-yellow-600">{{ $estimated }} menit</b></span>
            <span>Quiz Path: <b class="text-yellow-600">{{ $path->quiz?->questions?->count() ?? 0 }} soal</b></span>
        </div>

        {{-- Progress --}}
        <x-progress-bar :value="$progressValue" color="yellow" />
    </div>

    @php
    $steps = [];

    foreach ($path->courses as $course) {

        $videoMinutes = 0;

        if ($course->youtubeVideo?->duration) {
            try {
                $i = new DateInterval($course->youtubeVideo->duration);
                $videoMinutes = ($i->h * 60) + $i->i;
            } catch (Exception $e) {}
        }

        if ($course->youtubeVideo) {
            $steps[] = [
                'title' => "Video: {$course->title}",
                'subtitle' => "Durasi: {$videoMinutes} menit",
                'bg' => 'bg-yellow-50',
                'accent' => 'yellow',
                'completed' => $course->progress?->video_completed ?? false,
                'url' => route('path.course.watch', [
                    'path' => $path->id,
                    'course' => $course->id
                ]),
            ];
        }

        if ($course->quiz) {
            $steps[] = [
                'title' => "Quiz: {$course->title}",
                'subtitle' => $course->quiz->questions->count() . ' soal',
                'bg' => 'bg-green-50',
                'accent' => 'green',
                'completed' => $course->progress?->quiz_completed ?? false,
'url' => route('path.course.quiz', [
    'path' => $path->id,
    'course' => $course->id
]),

            ];
        }
    }

if ($path->quiz) {
    $steps[] = [
        'title' => "Quiz Path",
        'subtitle' => $path->quiz->questions->count() . " soal",
        'bg' => 'bg-yellow-100',
        'accent' => 'yellow',
        'completed' => $userPathProgress?->quiz_completed ?? false,
        'url' => route('path.quiz', $path->id),
    ];
}

@endphp


    {{-- STEP GRID --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

@foreach($steps as $i => $step)

    @php
        // Lock card jika step sebelumnya belum selesai
        $locked = false;
        if ($i > 0) {
            $prevStep = $steps[$i - 1];
            $locked = !$prevStep['completed'];
        }
    @endphp

    <a href="{{ $locked ? '#' : $step['url'] }}"
       class="block transition-transform hover:scale-[1.02] {{ $locked ? 'pointer-events-none opacity-50' : '' }}">

        <div class="relative p-6 shadow-md rounded-2xl border border-gray-200 hover:shadow-xl {{ $step['bg'] }}">

            {{-- Step Badge --}}
            <span class="text-xs font-bold px-3 py-1 rounded-full text-white
                bg-{{ $step['accent'] }}-600 shadow">
                #{{ $i + 1 }}
            </span>

            {{-- Title --}}
            <h3 class="font-bold text-gray-900 mt-3 mb-1 text-lg">
                {{ $step['title'] }}
            </h3>

            {{-- Subtitle --}}
            <p class="text-gray-700 text-sm mb-10">{{ $step['subtitle'] }}</p>

            {{-- Status Icon --}}
            <div class="absolute left-0 right-0 bottom-4 flex justify-center">

                @if($step['completed'])
                    <svg class="h-8 w-8 text-green-600" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M2.25 12a9.75 9.75 0 1119.5 0 9.75 9.75 0 01-19.5 0zm14.03-2.47a.75.75 0 10-1.06-1.06l-5.22 5.22-2.22-2.22a.75.75 0 10-1.06 1.06l2.75 2.75a.75.75 0 001.06 0l5.75-5.75z"/>
                    </svg>
                @else
                    <svg class="h-8 w-8 text-gray-600" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M12.97 4.72a.75.75 0 011.06 0l6 6a.75.75 0 010 1.06l-6 6a.75.75 0 11-1.06-1.06l4.72-4.72H4a.75.75 0 010-1.5h13.69l-4.72-4.72a.75.75 0 010-1.06z"/>
                    </svg>
                @endif

            </div>

        </div>

    </a>

@endforeach


    </div>

</div>
@endsection
