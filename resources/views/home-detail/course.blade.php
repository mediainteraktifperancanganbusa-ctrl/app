@extends('layouts.app')

@section('title', $course->title)

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">

    {{-- HEADER --}}
    <div class="bg-white shadow-xl rounded-3xl p-8 mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ $course->title }}</h1>
        <p class="text-gray-600 mb-4">{{ $course->description }}</p>

        {{-- Duration + Quiz Info --}}
        <div class="flex items-center gap-6 text-gray-500 mb-6">
            <span>Durasi: <b class="text-yellow-600">{{ $estimated }} menit</b></span>
            <span>Quiz: <b class="text-yellow-600">{{ $course->quiz?->questions?->count() ?? 0 }} soal</b></span>
        </div>

        {{-- Progress --}}
        <x-progress-bar :value="$progressValue" />
    </div>

    @php
        $steps = [];

        // STEP VIDEO
        if ($course->youtubeVideo) {
            $steps[] = [
                'bg' => 'bg-yellow-50',
                'accent' => 'yellow',
                'title' => 'Video Course',
'subtitle' => "Durasi: {$videoDuration} menit",
                'completed' => $progress?->video_completed ?? false,
                'url' => route('course.watch', $course->id),
            ];
        }

        // STEP QUIZ
if ($course->quiz) {
    $steps[] = [
        'bg' => 'bg-green-50',
        'accent' => 'green',
        'title' => 'Quiz Course',
        'subtitle' => $course->quiz->questions->count() . " soal",
        'completed' => $progress?->quiz_completed ?? false,
        'url' => route('course.quiz', $course->id),
    ];
}

    @endphp

    
{{-- STEP CARDS (CLICKABLE) --}}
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
           class="block relative p-6 shadow-md rounded-2xl border border-gray-200
                  hover:shadow-xl hover:scale-[1.02] transition {{ $step['bg'] }}
                  {{ $locked ? 'pointer-events-none opacity-50' : '' }}">

            {{-- Step Badge --}}
            <span class="text-xs font-semibold px-3 py-1 rounded-full text-white bg-{{ $step['accent'] }}-600">
                #{{ $i + 1 }}
            </span>

            {{-- Title --}}
            <h3 class="font-bold text-gray-900 mt-3 mb-1">{{ $step['title'] }}</h3>

            {{-- Subtitle --}}
            <p class="text-gray-700 text-sm mb-10">{{ $step['subtitle'] }}</p>

            {{-- STATUS ICON CENTER BOTTOM --}}
            <div class="absolute left-0 right-0 bottom-4 flex justify-center">

                @if($step['completed'])
                    {{-- CHECK SVG --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600"
                        viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M2.25 12a9.75 9.75 0 1119.5 0 9.75 9.75 0 01-19.5 0zm14.03-2.47a.75.75 0 10-1.06-1.06l-5.22 5.22-2.22-2.22a.75.75 0 10-1.06 1.06l2.75 2.75a.75.75 0 001.06 0l5.75-5.75z"/>
                    </svg>
                @else
                    {{-- ARROW SVG --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-600"
                        viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M12.97 4.72a.75.75 0 011.06 0l6 6a.75.75 0 010 1.06l-6 6a.75.75 0 11-1.06-1.06l4.72-4.72H4a.75.75 0 010-1.5h13.69l-4.72-4.72a.75.75 0 010-1.06z"/>
                    </svg>
                @endif

            </div>

        </a>

    @endforeach
</div>


</div>
@endsection
