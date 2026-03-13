@extends('layouts.admin')
@section('title', 'Edit Path')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white border rounded-2xl p-6 shadow">

    {{-- Back Button --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Path</h1>

        <a href="{{ route('admin.paths.index') }}">
            <x-primary-button class="bg-gray-200 text-gray-700 hover:bg-gray-300">
                Back
            </x-primary-button>
        </a>
    </div>

    <form action="{{ route('admin.paths.update', $path->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-4">
            <label class="font-semibold block mb-1">Title</label>
            <input type="text" name="title" value="{{ $path->title }}" 
                   class="w-full border px-3 py-2 rounded">
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label class="font-semibold block mb-1">Description</label>
            <textarea name="description" rows="3"
                      class="w-full border px-3 py-2 rounded">{{ $path->description }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Quiz --}}
        <div class="mb-6">
            <label class="font-semibold block mb-1">Quiz (Path)</label>
            <select name="quiz_id" class="w-full border px-3 py-2 rounded">
                <option value="">-- No Quiz --</option>
                @foreach($quizzes as $quiz)
                    <option value="{{ $quiz->id }}"
                        {{ $path->quiz_id == $quiz->id ? 'selected' : '' }}>
                        {{ $quiz->title }}
                    </option>
                @endforeach
            </select>
            @error('quiz_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Courses --}}
        <div class="mb-6">
            <label class="font-semibold block mb-2">Pilih Course & Urutkan</label>

            @error('courses')
                <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
            @enderror

            <ul id="course-list" class="space-y-2">
                @foreach($courses as $course)
                    <li draggable="true"
                        class="course-item flex items-center gap-3 p-4 border rounded-xl bg-gray-50">

                        {{-- Checkbox --}}
                        <input type="checkbox"
                               class="select-course h-5 w-5"
                               data-id="{{ $course->id }}"
                               {{ $path->courses->contains($course->id) ? 'checked' : '' }}>

                        {{-- Hidden input --}}
                        <input type="hidden"
                               name="courses[]"
                               value="{{ $course->id }}"
                               {{ $path->courses->contains($course->id) ? '' : 'disabled' }}>

                        <div class="flex-1">
                            <p class="font-semibold">{{ $course->title }}</p>
                            <p class="text-sm text-gray-500">Video: {{ $course->youtubeVideo->title }}</p>
                            <p class="text-sm text-gray-500">Quiz: {{ $course->quiz->title }}</p>
                        </div>

                    </li>
                @endforeach
            </ul>

        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Update Path
        </button>
    </form>
</div>

<script>
    const list = document.getElementById("course-list");
    let dragging = null;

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

    document.querySelectorAll('.select-course').forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            const hidden = checkbox.parentElement.querySelector('input[type="hidden"]');
            hidden.disabled = !checkbox.checked;
        });
    });
</script>
@endsection
