@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold text-yellow-600">Edit User</h1>
    <a href="{{ route('admin.users.index') }}">
        <x-primary-button type="button" class="bg-gray-200 text-white hover:bg-gray-300">Back</x-primary-button>
    </a>
</div>

<x-input-error :messages="$errors->all()" />

<form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6 max-w-md">
    @csrf
    @method('PUT') {{-- Method override untuk update --}}

    <div class="space-y-2">
        <x-input-label value="Name" />
        <x-text-input name="name" value="{{ old('name', $user->name) }}" class="w-full px-3 py-2" />
    </div>

    <div class="space-y-2">
        <x-input-label value="Email" />
        <x-text-input name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full px-3 py-2" />
    </div>

    <div class="space-y-2">
        <x-input-password name="password" label="Password (leave blank to keep current)" />
    </div>

    <div class="space-y-2">
        <x-input-password name="password_confirmation" label="Confirm Password" />
    </div>

    <div class="space-y-2">
        <x-input-label value="Role" />
        <x-select name="role" class="w-full px-3 py-2 rounded">
            <option value="user" {{ old('role', $user->role)=='user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ old('role', $user->role)=='admin' ? 'selected' : '' }}>Admin</option>
        </x-select>
    </div>

    <x-primary-button class="px-6 py-2">Update</x-primary-button>
</form>
@endsection

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';

    btn.innerHTML = isPassword
        ? `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
            </svg>
            ` // mata terbuka
        : `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
            </svg>
        `; // mata tertutup
        }
</script>
