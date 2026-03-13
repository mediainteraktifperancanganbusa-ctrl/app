<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="/favicon.png">
    <title>{{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        function sidebarState() {
            return {
                sidebarOpen: localStorage.getItem('sidebarOpen') === 'false' ? false : true,
                toggle() {
                    this.sidebarOpen = !this.sidebarOpen;
                    localStorage.setItem('sidebarOpen', this.sidebarOpen);
                }
            }
        }
    </script>
</head>
<body class="bg-white" x-data="sidebarState()">

    {{-- SIDEBAR --}}
    <aside 
        class="fixed top-16 left-0 h-screen max-h-screen bg-white shadow-lg border-r border-gray-200 transition-all duration-300"
        :class="sidebarOpen ? 'w-64' : 'w-20'"
    >
        <nav class="mt-4 px-3 flex flex-col gap-2">
            <a href="/" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
                {{ Request::is('/') ? 'bg-yellow-100 text-yellow-600' : 'text-gray-800 hover:bg-yellow-100 hover:text-yellow-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span x-show="sidebarOpen" class="font-medium">Home</span>
            </a>

            <a href="/courses" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
                {{ Request::is('courses') ? 'bg-yellow-100 text-yellow-600' : 'text-gray-800 hover:bg-yellow-100 hover:text-yellow-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span x-show="sidebarOpen" class="font-medium">Courses</span>
            </a>

            <a href="/paths" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
                {{ Request::is('paths') ? 'bg-yellow-100 text-yellow-600' : 'text-gray-800 hover:bg-yellow-100 hover:text-yellow-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span x-show="sidebarOpen" class="font-medium">Paths</span>
            </a>

            @auth
            <a href="/profile" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
                {{ Request::is('profile') ? 'bg-yellow-100 text-yellow-600' : 'text-gray-800 hover:bg-yellow-100 hover:text-yellow-600' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span x-show="sidebarOpen" class="font-medium">Profile</span>
            </a>

            <div class="my-4 border-t border-gray-200"></div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-colors group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span x-show="sidebarOpen" class="font-medium">Logout</span>
                </button>
            </form>

            @endauth
        </nav>
    </aside>

    {{-- HEADER --}}
    <header class="bg-white shadow-sm h-16 flex fixed left-0 right-0 top-0 z-30">
        <div class="flex w-full justify-between px-6 items-center">

            {{-- Toggle + Logo --}}
            <div class="flex items-center gap-4">
                <button @click="toggle()" class="p-2 rounded-lg hover:bg-gray-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <img src="/storage/logo.png" class="h-10 w-auto" alt="Logo">
                <a href="/" class="text-2xl font-bold text-gray-600 hover:text-gray-700 transition-colors">{{ config('app.name') }}</a>
            </div>

            {{-- Auth menu --}}
            <nav class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-yellow-600 font-medium transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 font-medium transition-colors shadow-sm">Join</a>
                @endguest

                @auth
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                        <span class="text-gray-800 font-medium hidden md:block">{{ Auth::user()->name }}</span>
                    </div>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ request()->is('admin/dashboard') ? url('/') : route('admin.dashboard') }}" 
                        class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 font-medium transition-colors flex items-center gap-2">
                            
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                            <span>{{ request()->is('admin/dashboard') ? 'Go Home' : 'Dashboard' }}</span>
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="text-red-600 hover:text-red-700 font-medium transition-colors">Logout</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="pt-20 min-h-screen transition-all duration-300" :style="sidebarOpen ? 'padding-left: 16rem' : 'padding-left: 5rem'">
        <div class="p-6 max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>
    
<x-chatbot />

</body>
</html>
