<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GYMBRO - Konsol Admin')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-dark-bg text-white font-sans">
    <div class="min-h-screen md:flex">
        <aside class="hidden md:flex md:w-64 md:flex-col bg-dark-card border-r border-dark-border">
            <div class="p-6 flex items-center gap-3 border-b border-dark-border">
                <div class="w-8 h-8 bg-lime-accent rounded-lg flex items-center justify-center font-black text-black">G</div>
                <div>
                    <span class="text-sm font-black tracking-wider block">GYMBRO</span>
                    <span class="text-[10px] text-gray-500 font-bold uppercase">Konsol Admin</span>
                </div>
            </div>
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" @class(['block px-3 py-2.5 rounded-xl font-bold text-xs transition', 'bg-lime-accent text-black' => request()->routeIs('admin.dashboard'), 'text-gray-400 hover:text-white hover:bg-dark-inner' => ! request()->routeIs('admin.dashboard')])>
                    Dashboard
                </a>
                <a href="{{ route('admin.members.index') }}" @class(['block px-3 py-2.5 rounded-xl font-bold text-xs transition', 'bg-lime-accent text-black' => request()->routeIs('admin.members.*'), 'text-gray-400 hover:text-white hover:bg-dark-inner' => ! request()->routeIs('admin.members.*')])>
                    Manajemen Member
                </a>
            </nav>
            <div class="mt-auto p-4 border-t border-dark-border">
                <p class="text-xs font-bold text-white">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-gray-500">Administrator</p>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="bg-dark-card border-b border-dark-border px-4 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-20">
                <nav class="flex items-center gap-2 text-xs md:hidden">
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg text-gray-300 hover:bg-dark-inner">Dashboard</a>
                    <a href="{{ route('admin.members.index') }}" class="px-3 py-2 rounded-lg text-gray-300 hover:bg-dark-inner">Member</a>
                </nav>
                <form method="GET" action="{{ route('admin.members.index') }}" class="relative w-full md:w-96">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari member..." class="w-full bg-dark-bg border border-dark-border rounded-xl px-4 py-2 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-lime-accent">
                </form>
                <div class="flex items-center gap-4 ml-auto">
                    <div class="hidden sm:block text-right">
                        <p class="text-xs font-mono font-bold text-white">{{ now()->format('H:i:s') }} WIB</p>
                        <p class="text-[10px] text-gray-500">{{ now()->format('d/m/Y') }}</p>
                    </div>
                    <div class="flex items-center gap-3 pl-4 border-l border-dark-border">
                        <div class="w-9 h-9 bg-lime-accent text-black font-black text-xs rounded-xl flex items-center justify-center">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="text-xs font-black text-white">{{ Auth::user()->name }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-[10px] text-gray-500 hover:text-red-400 font-bold transition">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-4 md:p-8 space-y-8 bg-dark-bg">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
