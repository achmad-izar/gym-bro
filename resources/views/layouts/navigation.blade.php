<nav x-data="{ open: false }" class="bg-dark-inner border-b border-dark-border text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-8 h-8 bg-lime-accent rounded-lg flex items-center justify-center font-black text-black">G</span>
                    <span class="text-base font-black tracking-wider text-white">GYMBRO</span>
                </a>
                <div class="hidden sm:flex items-center space-x-2 text-xs">
                    <a href="{{ route('dashboard') }}" @class(['bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border' => request()->routeIs('dashboard'), 'text-gray-400 hover:text-white px-4 py-2 rounded-lg transition' => ! request()->routeIs('dashboard')])>
                        Dashboard
                    </a>
                    <a href="{{ route('status.antrean') }}" @class(['bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border' => request()->routeIs('status.antrean'), 'text-gray-400 hover:text-white px-4 py-2 rounded-lg transition' => ! request()->routeIs('status.antrean')])>
                        Status Antrean
                    </a>
                    <a href="{{ route('member.profile') }}" @class(['bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border' => request()->routeIs('member.profile'), 'text-gray-400 hover:text-white px-4 py-2 rounded-lg transition' => ! request()->routeIs('member.profile')])>
                        Profil Saya
                    </a>
                    <a href="{{ route('member.ai') }}" @class(['bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border' => request()->routeIs('member.ai*'), 'text-gray-400 hover:text-white px-4 py-2 rounded-lg transition' => ! request()->routeIs('member.ai*')])>
                        Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1.5 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-4 text-xs">
                <span class="text-gray-300">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-dark-bg border border-dark-border text-gray-300 hover:text-white px-3 py-2 rounded-lg transition">
                        Keluar
                    </button>
                </form>
            </div>

            <button @click="open = ! open" class="sm:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-400 hover:text-white hover:bg-dark-bg focus:outline-none transition" aria-label="Buka navigasi">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{ 'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{ 'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden sm:hidden border-t border-dark-border bg-dark-inner px-4 pt-2 pb-4 space-y-1">
        <a href="{{ route('dashboard') }}" @class(['block px-3 py-2 rounded-lg text-sm' => true, 'bg-dark-bg text-lime-accent font-bold' => request()->routeIs('dashboard'), 'text-gray-300 hover:text-white hover:bg-dark-bg' => ! request()->routeIs('dashboard')])>
            Dashboard
        </a>
        <a href="{{ route('status.antrean') }}" @class(['block px-3 py-2 rounded-lg text-sm' => true, 'bg-dark-bg text-lime-accent font-bold' => request()->routeIs('status.antrean'), 'text-gray-300 hover:text-white hover:bg-dark-bg' => ! request()->routeIs('status.antrean')])>
            Status Antrean
        </a>
        <a href="{{ route('member.profile') }}" @class(['block px-3 py-2 rounded-lg text-sm' => true, 'bg-dark-bg text-lime-accent font-bold' => request()->routeIs('member.profile'), 'text-gray-300 hover:text-white hover:bg-dark-bg' => ! request()->routeIs('member.profile')])>
            Profil Saya
        </a>
        <a href="{{ route('member.ai') }}" @class(['block px-3 py-2 rounded-lg text-sm' => true, 'bg-dark-bg text-lime-accent font-bold' => request()->routeIs('member.ai*'), 'text-gray-300 hover:text-white hover:bg-dark-bg' => ! request()->routeIs('member.ai*')])>
            Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1.5 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
        </a>
        <div class="border-t border-dark-border mt-3 pt-3">
            <p class="px-3 text-xs text-gray-400">{{ Auth::user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm text-gray-300 hover:text-white hover:bg-dark-bg">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>
