<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="/favicon.jpeg">
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name') }}</title>
    
    <livewire:styles />
    <livewire:scripts />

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

<!-- SIDEBAR -->
<aside class="fixed top-16 left-0 h-screen max-h-screen bg-white shadow-lg border-r border-gray-200 transition-all duration-300"
    :class="sidebarOpen ? 'w-64' : 'w-20'">
    <nav class="mt-4 px-3 flex flex-col gap-2">

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}" 
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
            {{ Request::is('admin/dashboard') ? 'bg-yellow-100 text-yellow-600' : 'text-gray-700 hover:bg-yellow-50 hover:text-yellow-600' }}">
            
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>

            <span x-show="sidebarOpen" class="font-medium">Dashboard</span>
        </a>

        <!-- Courses -->
        <a href="{{ route('admin.courses.index') }}" 
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
                text-gray-700 hover:bg-yellow-50 hover:text-yellow-600">
            
            <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
            </svg>

            <span x-show="sidebarOpen" class="font-medium">Courses</span>
        </a>

        <!-- Paths -->
        <a href="{{ route('admin.paths.index') }}" 
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
                text-gray-700 hover:bg-yellow-50 hover:text-yellow-600">
            
            <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
            </svg>

            <span x-show="sidebarOpen" class="font-medium">Learning Paths</span>
        </a>

        <div class="my-4 border-t border-gray-200"></div>

        <!-- Section title -->
        <span class="px-4 py-2 text-yellow-600 font-semibold uppercase text-xs tracking-wider"
            x-show="sidebarOpen">Data Management</span>

        <!-- YouTube -->
        <a href="{{ route('admin.youtube.index') }}" 
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
                text-gray-700 hover:bg-yellow-50 hover:text-yellow-600">
            
            <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>

            <span x-show="sidebarOpen" class="font-medium">YouTube</span>
        </a>

        <!-- Quiz -->
        <a href="{{ route('admin.quiz.index') }}" 
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors group
                text-gray-700 hover:bg-yellow-50 hover:text-yellow-600">
            
            <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none"
                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8.25 7.5V6.108c0-1.135.845-2.098 1.976-2.192.373-.03.748-.057 1.123-.08M15.75 18H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08M15.75 18.75v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5A3.375 3.375 0 0 0 6.375 7.5H5.25m11.9-3.664A2.251 2.251 0 0 0 15 2.25h-1.5a2.251 2.251 0 0 0-2.15 1.586m5.8 0c.065.21.1.433.1.664v.75h-6V4.5c0-.231.035-.454.1-.664M6.75 7.5H4.875c-.621 0-1.125.504-1.125 1.125v12c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V16.5a9 9 0 0 0-9-9Z" />
            </svg>

            <span x-show="sidebarOpen" class="font-medium">Quiz</span>
        </a>

        <div class="my-4 border-t border-gray-200"></div>

        <!-- Danger Zone -->
        <span class="px-4 py-2 text-red-600 font-semibold uppercase text-xs tracking-wider" x-show="sidebarOpen">
            Danger Zone
        </span>

        <!-- Users -->
        <a href="{{ route('admin.users.index') }}" 
            class="flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors group">
            
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8c1.657 0 3-1.343 3-3S13.657 2 12 2 9 3.343 9 5s1.343 3 3 3zM6 22v-2a4 4 0 014-4h4a4 4 0 014 4v2" />
            </svg>

            <span x-show="sidebarOpen" class="font-medium">Users</span>
        </a>

        <div class="my-4 border-t border-gray-200"></div>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" 
                class="flex w-full items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors group">
                
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>

                <span x-show="sidebarOpen" class="font-medium">Logout</span>
            </button>
        </form>
    </nav>
</aside>

<!-- HEADER -->
<header class="bg-white shadow-sm h-16 flex fixed left-0 right-0 top-0 z-30">
    <div class="flex w-full justify-between px-6 items-center">

        <div class="flex items-center gap-4">
            <button @click="toggle()" class="p-2 rounded-lg hover:bg-gray-100 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <img src="/storage/logo.png" class="h-10 w-auto" alt="Logo">

            <span class="text-2xl font-bold text-gray-600">
                {{ config('app.name') }}
                <span class="ml-2 bg-yellow-200 rounded-xl text-sm text-yellow-700 px-3 py-1">Dashboard</span>
            </span>
        </div>

        <div class="flex items-center gap-4">

            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-yellow-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-semibold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <span class="text-gray-700 font-medium hidden md:block">{{ Auth::user()->name }}</span>
            </div>

            <a href="{{ url('/') }}" 
                class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-medium transition-colors flex items-center gap-2">
                
                <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>

                <span>Home</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="text-red-600 hover:text-red-700 font-medium transition-colors">Logout</button>
            </form>
        </div>
    </div>
</header>

<!-- MAIN CONTENT -->
<main class="pt-20 min-h-screen transition-all duration-300" 
    :style="sidebarOpen ? 'padding-left: 16rem' : 'padding-left: 5rem'">
    
    <div class="p-6 max-w-7xl mx-auto">
        @yield('content')
    </div>
</main>

</body>
</html>
