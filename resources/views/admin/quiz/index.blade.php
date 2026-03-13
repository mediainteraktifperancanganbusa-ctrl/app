@extends('layouts.admin')

@section('title','Quiz')

@section('content')
<div class="flex flex-col gap-6 max-w-7xl mx-auto mt-10">

    <div class="flex justify-between items-center mb-4">
        <h1 class="text-3xl font-bold text-yellow-600">Quiz List</h1>

        <a href="{{ route('admin.quiz.create') }}">
            <x-primary-button class="inline-flex items-center justify-center h-8 px-4 bg-yellow-600 hover:bg-yellow-700 text-white text-sm">
                + Add Quiz
            </x-primary-button>
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-lg shadow border border-yellow-200 mt-6 bg-white">
        <table class="min-w-full table-auto divide-y divide-yellow-200">

            <thead class="bg-yellow-50 text-yellow-700 uppercase text-sm">
                <tr>
                    <th class="px-6 py-3 border-b font-semibold text-left w-16 whitespace-nowrap">#</th>
                    <th class="px-6 py-3 border-b font-semibold text-left w-64 whitespace-nowrap">Title</th>
                    <th class="px-6 py-3 border-b font-semibold text-left w-32 whitespace-nowrap">Type</th>
                    <th class="px-6 py-3 border-b font-semibold text-left w-[35%] whitespace-nowrap">Questions</th>
                    <th class="px-6 py-3 border-b font-semibold text-left w-40 whitespace-nowrap">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-yellow-100 text-sm text-gray-700">
                @forelse($quizzes as $quiz)
                    <tr class="hover:bg-yellow-50 transition">

                        <td class="px-6 py-3 border-b align-middle">
                            {{ $loop->iteration + ($quizzes->currentPage() - 1) * $quizzes->perPage() }}
                        </td>

                        <td class="px-6 py-3 border-b align-middle font-semibold text-gray-800 truncate">
                            {{ $quiz->title }}
                        </td>

                        <td class="px-6 py-3 border-b align-middle">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-200 text-yellow-800">
                                {{ ucfirst($quiz->type) }}
                            </span>
                        </td>

                        <td class="px-6 py-3 border-b align-middle">
                            {{ $quiz->questions->pluck('question')->map(fn($q) => Str::limit($q, 40))->join(', ') }}
                        </td>

                        <td class="px-6 py-3 border-b align-middle">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.quiz.edit', $quiz->id) }}">
                                    <x-primary-button class="h-8 px-3 text-sm bg-yellow-500 hover:bg-yellow-600 text-white">
                                        Edit
                                    </x-primary-button>
                                </a>

                                <form 
                                    action="{{ route('admin.quiz.destroy', $quiz->id) }}" 
                                    method="POST"
                                    onsubmit="return confirm('Hapus quiz ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <x-primary-button type="submit" class="h-8 px-3 text-sm bg-red-600 hover:bg-red-700 text-white">
                                        Delete
                                    </x-primary-button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-4 py-6 text-gray-500">
                            Belum ada quiz.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

        <div class="mt-4 px-4 pb-4">
            {{ $quizzes->links('pagination::tailwind') }}
        </div>
    </div>
</div>
@endsection
