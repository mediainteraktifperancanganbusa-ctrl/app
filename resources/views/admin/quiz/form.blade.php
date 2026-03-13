@php
    $isEdit = isset($quiz);
    $questions = old('questions', $isEdit && $quiz->questions ? $quiz->questions->toArray() : []);
@endphp

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-yellow-600">
        {{ $isEdit ? 'Edit Quiz' : 'Create New Quiz' }}
    </h1>

    <a href="{{ route('admin.quiz.index') }}">
        <x-primary-button type="button" class="bg-gray-200 text-white hover:bg-gray-300">
            Back
        </x-primary-button>
    </a>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-yellow-200 p-8 space-y-8">

    <form action="{{ $isEdit ? route('admin.quiz.update', $quiz->id) : route('admin.quiz.store') }}" method="POST">
        @csrf
        @if($isEdit) @method('PUT') @endif

        {{-- ======================= QUIZ INFO ======================= --}}
        <div class="space-y-6">

            {{-- Title --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $quiz->title ?? '') }}"
                       class="w-full px-4 py-3 border border-yellow-200 rounded-lg focus:ring-2 focus:ring-yellow-300 focus:border-yellow-500 outline-none"
                       placeholder="Masukkan judul quiz...">
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-3 border border-yellow-200 rounded-lg focus:ring-2 focus:ring-yellow-300 focus:border-yellow-500 outline-none resize-none"
                    placeholder="Masukkan deskripsi quiz">{{ old('description', $quiz->description ?? '') }}</textarea>
                @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Type --}}
            <div class="max-w-xs">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                <select name="type"
                    class="w-full px-4 py-3 border border-yellow-200 rounded-lg focus:ring-2 focus:ring-yellow-300 focus:border-yellow-500 outline-none bg-white">
                    <option value="path" {{ old('type', $quiz->type ?? '') == 'path' ? 'selected' : '' }}>Path</option>
                    <option value="course" {{ old('type', $quiz->type ?? '') == 'course' ? 'selected' : '' }}>Course</option>
                </select>
            </div>
        </div>

        {{-- ======================= QUESTIONS ======================= --}}
        <div class="space-y-6 mt-8">
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">Pertanyaan</h2>

                <button type="button" id="add-question"
                    class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Tambah Pertanyaan
                </button>
            </div>

            <div id="questions-wrapper">
                @forelse($questions as $index => $q)
                    <div class="question-item bg-yellow-50 border border-yellow-300 rounded-xl p-6 shadow-sm mb-4">

                        {{-- Header --}}
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-semibold text-gray-800">Pertanyaan {{ $index + 1 }}</h3>

                            <button type="button"
                                class="remove-question px-3 py-1 text-sm bg-red-100 text-red-700 border border-red-300 rounded-lg hover:bg-red-200">
                                Remove
                            </button>
                        </div>

                        {{-- Question Text --}}
                        <textarea name="questions[{{ $index }}][question]" rows="2"
                            class="w-full px-4 py-3 border border-yellow-200 rounded-lg mb-4 focus:ring-2 focus:ring-yellow-300 focus:border-yellow-500 outline-none resize-none"
                            placeholder="Tulis pertanyaan...">{{ $q['question'] ?? '' }}</textarea>

                        {{-- Options A-D --}}
                        @foreach(['A','B','C','D'] as $key)
                            <div class="flex gap-3 items-center mb-3">
                                <span class="bg-yellow-600 text-white w-7 h-7 rounded-lg flex items-center justify-center font-bold">{{ $key }}</span>

                                <input type="text" name="questions[{{ $index }}][options][{{ $key }}][text]"
                                    class="flex-1 px-3 py-2 border border-yellow-200 rounded-lg focus:ring-2 focus:ring-yellow-300 focus:border-yellow-500"
                                    placeholder="Teks pilihan {{ $key }}"
                                    value="{{ $q['options'][$key]['text'] ?? '' }}">

                                <input type="text" name="questions[{{ $index }}][options][{{ $key }}][description]"
                                    class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-gray-300 focus:border-gray-400"
                                    placeholder="Deskripsi (Opsional)"
                                    value="{{ $q['options'][$key]['description'] ?? '' }}">
                            </div>
                        @endforeach

                        {{-- Correct Answer --}}
                        <div class="max-w-xs mt-4">
                            <label class="block text-sm font-semibold mb-1">Jawaban Benar</label>
                            <select name="questions[{{ $index }}][answer]"
                                class="w-full px-4 py-2.5 border rounded-lg border-yellow-200 bg-white focus:ring-2 focus:ring-yellow-300 focus:border-yellow-500">
                                @foreach(['A','B','C','D'] as $key)
                                    <option value="{{ $key }}" {{ ($q['answer'] ?? '') == $key ? 'selected' : '' }}>
                                        Pilihan {{ $key }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 py-2">Belum ada pertanyaan.</p>
                @endforelse
            </div>
        </div>

        {{-- ======================= SUBMIT ======================= --}}
        <button type="submit" id="submit-quiz"
            class="px-6 py-3 bg-yellow-600 hover:bg-yellow-700 text-white rounded-xl font-semibold shadow-md mt-6">
            Simpan Quiz
        </button>

    </form>
</div>

{{-- ======================= SCRIPT ======================= --}}
<script>
    let questionIndex = {{ count($questions) }};
    const wrapper = document.getElementById('questions-wrapper');

    document.getElementById('add-question').addEventListener('click', () => {
        const html = `
        <div class="question-item bg-yellow-50 border border-yellow-300 rounded-xl p-6 shadow-sm mb-4">

            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800">Pertanyaan ${questionIndex + 1}</h3>
                <button type="button" class="remove-question px-3 py-1 text-sm bg-red-100 text-red-700 border border-red-300 rounded-lg hover:bg-red-200">
                    Remove
                </button>
            </div>

            <textarea name="questions[${questionIndex}][question]" rows="2"
                class="w-full px-4 py-3 border border-yellow-200 rounded-lg mb-4 focus:ring-2 focus:ring-yellow-300 focus:border-yellow-500 outline-none"
                placeholder="Tulis pertanyaan..."></textarea>

            ${['A','B','C','D'].map(key => `
                <div class="flex gap-3 items-center mb-3">
                    <span class="bg-yellow-600 text-white w-7 h-7 rounded-lg flex items-center justify-center font-bold">${key}</span>
                    <input type="text" name="questions[${questionIndex}][options][${key}][text]"
                        class="flex-1 px-3 py-2 border border-yellow-200 rounded-lg focus:ring-2 focus:ring-yellow-300"
                        placeholder="Teks pilihan ${key}">
                    <input type="text" name="questions[${questionIndex}][options][${key}][description]"
                        class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-gray-300"
                        placeholder="Deskripsi (Opsional)">
                </div>
            `).join('')}

            <div class="max-w-xs mt-4">
                <label class="block text-sm font-semibold mb-1">Jawaban Benar</label>
                <select name="questions[${questionIndex}][answer]"
                    class="w-full px-4 py-2.5 border border-yellow-200 rounded-lg">
                    ${['A','B','C','D'].map(key => `<option value="${key}">Pilihan ${key}</option>`).join('')}
                </select>
            </div>
        </div>`;

        wrapper.insertAdjacentHTML('beforeend', html);
        questionIndex++;
    });

    document.addEventListener('click', e => {
        if(e.target.closest('.remove-question')){
            e.target.closest('.question-item').remove();
        }
    });
</script>
