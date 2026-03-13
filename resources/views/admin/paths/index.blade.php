@extends('layouts.admin')
@section('title','Paths')

@section('content')
<div class="max-w-5xl mx-auto mt-10">

    <div class="bg-white border border-gray-200 rounded-2xl shadow p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Paths</h1>

            <a href="{{ route('admin.paths.create') }}">
                <x-primary-button class="bg-yellow-600 hover:bg-pink-700 text-white">
                    + Add Path
                </x-primary-button>
            </a>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-left text-sm text-gray-700">
                        <th class="p-3 border">#</th>
                        <th class="p-3 border">Title</th>
                        <th class="p-3 border">Courses</th>
                        <th class="p-3 border">Quiz (Path)</th>
                        <th class="p-3 border text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($paths as $path)
                    <tr>
                        <td class="p-3 border">{{ $loop->iteration }}</td>
                        <td class="p-3 border font-semibold">{{ $path->title }}</td>
                        <td class="p-3 border">{{ $path->courses_count }} Course</td>
                        <td class="p-3 border">
                            {{ $path->quiz?->title ?? '-' }}
                        </td>
                        <td class="p-3 border text-center flex gap-2 justify-center">

                            <a href="{{ route('admin.paths.edit', $path->id) }}"
                               class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                               Edit
                            </a>

                            <form action="{{ route('admin.paths.destroy', $path->id) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus path ini?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">
                            Belum ada path.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>
@endsection
