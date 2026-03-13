@extends('layouts.admin')
@section('title', 'Create Path')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white border rounded-2xl p-6 shadow">

    {{-- Header --}}

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Create Path</h1>

        <a href="{{ route('admin.paths.index') }}">
            <x-primary-button class="bg-gray-200 text-gray-700 hover:bg-gray-300">
                Back
            </x-primary-button>
        </a>
    </div>

    {{-- Error Messages --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-xl">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.paths.store') }}" method="POST">
        @csrf

        {{-- Title --}}
        <div class="mb-4">
            <label class="font-semibold block mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label class="font-semibold block mb-1">Description</label>
            <textarea name="description" rows="3"
                      class="w-full border px-3 py-2 rounded">{{ old('description') }}</textarea>
        </div>

        {{-- Path Quiz --}}
        <div class="mb-6">
            <label class="font-semibold block mb-1">Quiz (Path)</label>
            <select name="quiz_id" class="w-full border px-3 py-2 rounded">
                <option value="">-- No Quiz --</option>
                @foreach($quizzes as $quiz)
                    <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                @endforeach
            </select>
        </div>

        {{-- Courses --}}
        <div class="mb-6">
            <label class="font-semibold block mb-2">Pilih Course & Urutkan</label>
            <p class="text-sm text-gray-500 mb-2">Checklist untuk memilih, drag untuk mengurutkan</p>

            <ul id="course-list" class="space-y-2">
                @foreach($courses as $course)
                    <li draggable="true"
                        class="course-item flex items-center gap-3 p-4 border rounded-xl bg-gray-50">

                        {{-- Checkbox --}}
                        <input type="checkbox" class="select-course h-5 w-5">

                        {{-- Hidden Input --}}
                        <input type="hidden" name="courses[]" value="{{ $course->id }}" disabled>

                        <div class="flex-1">
                            <p class="font-semibold">{{ $course->title }}</p>
                            @if($course->youtubeVideo)
                                <p class="text-sm text-gray-500">Video: {{ $course->youtubeVideo->title }}</p>
                            @endif
                            @if($course->quiz)
                                <p class="text-sm text-gray-500">Quiz: {{ $course->quiz->title }}</p>
                            @endif
                        </div>

                    </li>
                @endforeach
            </ul>

        </div>

        <button class="px-4 py-2 bg-yellow-600 text-white rounded-xl hover:bg-yellow-700">
            Create Path
        </button>
    </form>
</div>

{{-- Script --}}
<script>
    const list = document.getElementById("course-list");
    let dragging = null;

    // Dragging
    list.addEventListener("dragstart", e => {
        dragging = e.target;
        e.target.classList.add("opacity-50");
    });

    list.addEventListener("dragend", e => {
        e.target.classList.remove("opacity-50");
    });

    list.addEventListener("dragover", e => {
        e.preventDefault();
        const target = [...list.children].find(li =>
            e.clientY <= li.offsetTop + li.offsetHeight / 2
        );
        list.insertBefore(dragging, target);
    });

    // Checkbox toggle
    document.querySelectorAll('.select-course').forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            const hiddenInput = checkbox.parentElement.querySelector('input[type="hidden"]');
            hiddenInput.disabled = !checkbox.checked;
        });
    });
</script>
@endsection
