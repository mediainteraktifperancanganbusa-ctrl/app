@extends('layouts.admin')
@section('title','Edit Quiz')

@section('content')
<div class="max-w-6xl mx-auto mt-10">

    @if ($errors->any())
        <div class="p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 rounded-lg shadow mb-6">
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('admin.quiz.form', ['quiz' => $quiz])
</div>
@endsection
