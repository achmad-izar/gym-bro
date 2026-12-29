<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GYMBRO - Profil Saya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-dark-bg text-white min-h-screen flex items-center justify-center p-2 md:p-6">
    <div class="w-full max-w-[1400px] bg-dark-card border border-dark-border rounded-xl shadow-2xl overflow-hidden relative">
        <div class="bg-dark-inner border-b border-dark-border px-4 py-3 flex items-center justify-between relative z-20">
            <div class="flex items-center space-x-2">
                <span class="w-3 h-3 bg-[#FF5F56] rounded-full inline-block"></span>
                <span class="w-3 h-3 bg-[#FFBD2E] rounded-full inline-block"></span>
                <span class="w-3 h-3 bg-[#27C93F] rounded-full inline-block"></span>
            </div>
            <div class="w-full max-w-xs bg-dark-bg border border-dark-border rounded-md px-4 py-1 text-center text-[11px] text-gray-500">
                https://gymbro.id/member/profil-saya
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-[11px] bg-[#FF5F56]/20 text-[#FF5F56] border border-[#FF5F56]/40 px-3 py-1 rounded hover:bg-[#FF5F56] hover:text-white transition font-bold uppercase">
                    Keluar
                </button>
            </form>
        </div>

        <div class="bg-dark-inner border-b border-dark-border px-6 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center space-x-8">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 bg-lime-accent rounded-lg flex items-center justify-center font-black text-black">
                        <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 12h16M7 8v8M17 8v8"></path></svg>
                    </div>
                    <span class="text-base font-black tracking-wider text-white">GYMBRO</span>
                </div>
                <nav class="hidden md:flex items-center space-x-2 text-xs">
                    <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg transition">Dashboard</a>
                    <a href="{{ route('status.antrean') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg transition">Status Antrean</a>
                    <a href="{{ route('member.profile') }}" class="bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border">Profil Saya</a>
                    <a href="{{ route('member.ai') }}" @class(['bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border' => request()->routeIs('member.ai*'), 'text-gray-400 hover:text-white px-4 py-2 rounded-lg transition' => ! request()->routeIs('member.ai*')])>
                        Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1.5 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                    </a>
                </nav>
            </div>
            <div class="flex items-center space-x-4">
                <span class="hidden sm:inline-flex items-center bg-dark-bg border border-dark-border text-lime-accent text-[10px] font-extrabold px-3 py-1.5 rounded-full uppercase tracking-wider">
                    ● {{ $user->membership_type ?? 'GOLD MEMBER' }}
                </span>
                <div class="w-8 h-8 bg-dark-bg border border-dark-border rounded-full flex items-center justify-center text-lime-accent text-xs font-bold">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="text-xs">
                    <p class="font-bold text-white leading-tight">{{ $user->name }}</p>
                    <p class="text-[10px] text-gray-500">ID: {{ $user->member_id ?? '#GB-0000' }}</p>
                </div>
            </div>
            <nav class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full text-center text-xs md:hidden">
                <a href="{{ route('dashboard') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Dashboard</a>
                <a href="{{ route('status.antrean') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Status Antrean</a>
                <a href="{{ route('member.profile') }}" class="bg-dark-bg border border-dark-border text-lime-accent font-bold px-2 py-2 rounded-lg">Profil Saya</a>
                <a href="{{ route('member.ai') }}" @class(['bg-dark-bg border border-dark-border text-lime-accent font-bold px-2 py-2 rounded-lg' => request()->routeIs('member.ai*'), 'bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg' => ! request()->routeIs('member.ai*')])>
                    Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                </a>
            </nav>
        </div>

        <main class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-6 bg-dark-card">
            @if (session('status') === 'profile-updated')
                <div class="lg:col-span-3 bg-lime-accent/10 border border-lime-accent/30 text-lime-accent px-4 py-3 rounded-xl text-xs font-bold">
                    Profil berhasil diperbarui!
                </div>
            @endif

            <div class="space-y-6">
                <section class="bg-dark-inner border border-dark-border rounded-xl p-6 text-center space-y-4">
                    <div class="w-20 h-20 mx-auto rounded-full bg-dark-bg border-2 border-lime-accent flex items-center justify-center text-lime-accent font-black text-xl">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="text-base font-black text-white">{{ $user->name }}</h2>
                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                    </div>
                    <div class="inline-block bg-lime-accent/10 text-lime-accent border border-lime-accent/20 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider">
                        {{ $user->membership_status }} · {{ $user->membership_type }}
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-4 border-t border-dark-border text-center">
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Total Latihan</p>
                            <p class="text-sm font-black text-white">{{ $user->total_sessions }} Sesi</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Antrean Hari Ini</p>
                            <p class="text-sm font-black text-lime-accent">{{ $todayTicketCount }} Tiket</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-500 uppercase font-bold">Sisa Paket</p>
                            <p class="text-sm font-black text-white">{{ $membershipDaysRemaining === null ? 'Belum diatur' : $membershipDaysRemaining.' Hari' }}</p>
                        </div>
                    </div>
                </section>

                <section class="bg-dark-inner border border-dark-border rounded-xl p-6 text-center space-y-4">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-gray-300">Identitas Member</h3>
                    <p class="text-[10px] text-gray-500">ID keanggotaan yang tersimpan pada akun Anda</p>
                    <div class="bg-dark-bg border border-dark-border rounded-xl p-6">
                        <p class="text-[10px] text-gray-500 uppercase font-bold">Member ID</p>
                        <p class="text-lg font-mono font-black text-lime-accent tracking-widest mt-2">{{ $user->member_id }}</p>
                    </div>
                    <div class="bg-dark-card border border-dark-border p-3.5 rounded-xl flex items-center space-x-3 text-left">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-gray-400">Status Check-In</p>
                            @if ($activeCheckIn)
                                <p class="text-xs font-bold text-lime-accent">SEDANG CHECK-IN · {{ $activeCheckIn->gymZone?->name ?? 'Zona tidak tersedia' }}</p>
                                <p class="text-[10px] text-gray-500">Sejak {{ $activeCheckIn->checked_in_at->format('d/m/Y H:i') }}</p>
                            @else
                                <p class="text-xs font-bold text-gray-400">BELUM CHECK-IN</p>
                            @endif
                        </div>
                    </div>
                </section>
            </div>

            <section class="lg:col-span-2 bg-dark-inner border border-dark-border p-6 md:p-8 rounded-xl space-y-6">
                <div>
                    <h2 class="text-sm font-black text-white uppercase tracking-wider">Informasi Akun &amp; Pengaturan Profil</h2>
                    <p class="text-xs text-gray-400 mt-1">Perbarui data kontak dan preferensi latihan Anda.</p>
                </div>

                <form action="{{ route('member.profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('patch')
                    <div class="space-y-4">
                        <h3 class="text-xs font-bold text-lime-accent uppercase tracking-wider">Data Diri &amp; Kontak</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-[11px] font-bold text-gray-400 mb-1">Nama Lengkap Member</label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-dark-input border border-dark-border rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-lime-accent">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-[11px] font-bold text-gray-400 mb-1">Alamat Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-dark-input border border-dark-border rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-lime-accent">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="phone" class="block text-[11px] font-bold text-gray-400 mb-1">Nomor WhatsApp / HP</label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full bg-dark-input border border-dark-border rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-lime-accent">
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="date_of_birth" class="block text-[11px] font-bold text-gray-400 mb-1">Tanggal Lahir</label>
                                <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" class="w-full bg-dark-input border border-dark-border rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-lime-accent">
                                @error('date_of_birth')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="training_focus" class="block text-[11px] font-bold text-gray-400 mb-1">Fokus Latihan</label>
                                <input id="training_focus" type="text" name="training_focus" value="{{ old('training_focus', $user->training_focus) }}" class="w-full bg-dark-input border border-dark-border rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-lime-accent">
                                @error('training_focus')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="favorite_zone" class="block text-[11px] font-bold text-gray-400 mb-1">Zona Favorit</label>
                                <input id="favorite_zone" type="text" name="favorite_zone" value="{{ old('favorite_zone', $user->favorite_zone) }}" class="w-full bg-dark-input border border-dark-border rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-lime-accent">
                                @error('favorite_zone')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-dark-border">
                        <a href="{{ route('member.profile') }}" class="bg-dark-card border border-dark-border text-gray-300 hover:text-white px-5 py-2.5 rounded-xl text-xs font-bold transition">Batal</a>
                        <button type="submit" class="bg-lime-accent text-black font-black px-6 py-2.5 rounded-xl text-xs uppercase tracking-wider hover:opacity-90 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
