@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="space-y-6">
        <h1 class="text-2xl font-bold text-yellow-600">Welcome, {{ Auth::user()->name }}</h1>
        <p class="text-gray-700">You are logged in as <strong>Admin</strong>.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
            <div class="bg-yellow-50 p-4 rounded shadow hover:shadow-md transition">
                <h4 class="font-semibold text-yellow-600">Total Users</h4>
                <p class="text-gray-700 mt-2">120</p>
            </div>

            <div class="bg-yellow-50 p-4 rounded shadow hover:shadow-md transition">
                <h4 class="font-semibold text-yellow-600">Courses</h4>
                <p class="text-gray-700 mt-2">35</p>
            </div>

            <div class="bg-yellow-50 p-4 rounded shadow hover:shadow-md transition">
                <h4 class="font-semibold text-yellow-600">Active Sessions</h4>
                <p class="text-gray-700 mt-2">14</p>
            </div>
        </div>
    </div>
@endsection
