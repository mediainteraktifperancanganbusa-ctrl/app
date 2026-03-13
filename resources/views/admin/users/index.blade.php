@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold text-pink-600">Users</h1>
    <a href="{{ route('admin.users.create') }}">
        <x-primary-button>Create User</x-primary-button>
    </a>
</div>

<x-input-error :messages="$errors->all()" />

<table class="w-full border rounded shadow">
    <thead class="bg-pink-50">
        <tr>
            <th class="px-4 py-2 border">#</th>
            <th class="px-4 py-2 border">Name</th>
            <th class="px-4 py-2 border">Email</th>
            <th class="px-4 py-2 border">Role</th>
            <th class="px-4 py-2 border">Status</th>
            <th class="px-4 py-2 border">Last Activity</th>
            <th class="px-4 py-2 border">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
            <td class="px-4 py-2 border">{{ $user->name }}</td>
            <td class="px-4 py-2 border">{{ $user->email }}</td>
            <td class="px-4 py-2 border">{{ ucfirst($user->role) }}</td>
            <td class="px-4 py-2 border">
                <span id="status-{{ $user->id }}">
                    @if($user->isOnline())
                        <span class="text-green-600 font-semibold">Online</span>
                    @else
                        <span class="text-gray-500">Offline</span>
                    @endif
                </span>
            </td>
            <td class="px-4 py-2 border">
                {{ $user->lastActivity() ? $user->lastActivity()->diffForHumans() : '-' }}
            </td>
            <td class="px-4 py-2 border flex gap-2">
                <a href="{{ route('admin.users.edit', $user) }}">
                    <x-primary-button type="button" class="bg-yellow-500 hover:bg-yellow-600">Edit</x-primary-button>
                </a>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <x-primary-button type="submit" class="bg-red-600 hover:bg-red-700">Delete</x-primary-button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function updateStatus() {
    $.get("{{ route('admin.users.status') }}", function(data) {
        for (const userId in data) {
            let statusEl = $('#status-' + userId);
            if(data[userId] === 'Online'){
                statusEl.html('<span class="text-green-600 font-semibold">Online</span>');
            } else {
                statusEl.html('<span class="text-gray-500">Offline</span>');
            }
        }
    });
}

setInterval(updateStatus, 10000);
</script>

