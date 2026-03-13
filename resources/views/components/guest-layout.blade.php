<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Self Learning Path') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-yellow-100 min-h-screen flex items-center justify-center">

    <div class="flex flex-col sm:flex-row items-stretch justify-center 
                w-full max-w-7xl px-4 gap-8 min-h-[520px]">

        <div class="hidden sm:flex w-3/5 h-full rounded-2xl">
            <img 
                src="{{ asset('storage/banner.png') }}" 
                alt="Belum ada foto"
                class="w-full h-full object-contain rounded-2xl"
            >
        </div>

        <div class="bg-white w-full sm:w-2/5 h-full rounded-2xl shadow-lg 
                    p-8 sm:p-12 flex flex-col justify-center">
            
            <div class="mb-6 text-center">
                <h1 class="text-3xl font-bold text-yellow-800">
                    {{ config('app.name', 'Self Learning Path') }}
                </h1>
                <p class="text-yellow-500 mt-2">
                    Welcome! Please login or register to continue.
                </p>
            </div>

            {{-- Slot for form --}}
            {{ $slot }}

            <div class="mt-6 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} {{ config('app.name', 'Self Learning Path') }}. All rights reserved.
            </div>
        </div>

    </div>

</body>
</html>
