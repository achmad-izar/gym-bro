<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GYMBRO - Dashboard Member</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-dark-bg text-white min-h-screen flex items-center justify-center p-2 md:p-6">
    <div class="w-full max-w-[1400px] bg-dark-card border border-dark-border rounded-xl shadow-2xl overflow-hidden">
        <div class="bg-dark-inner border-b border-dark-border px-4 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 bg-[#FF5F56] rounded-full"></span>
                <span class="w-3 h-3 bg-[#FFBD2E] rounded-full"></span>
                <span class="w-3 h-3 bg-[#27C93F] rounded-full"></span>
            </div>
            <div class="w-full max-w-xs bg-dark-bg border border-dark-border rounded-md px-4 py-1 text-center text-[11px] text-gray-500">
                gymbro.id/dashboard
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-[11px] bg-[#FF5F56]/20 text-[#FF5F56] border border-[#FF5F56]/40 px-3 py-1 rounded font-bold uppercase">Keluar</button>
            </form>
        </div>

        <div class="bg-dark-inner border-b border-dark-border px-6 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-lime-accent rounded-lg flex items-center justify-center font-black text-black">G</div>
                    <span class="text-base font-black tracking-wider">GYMBRO</span>
                </div>
                <nav class="hidden md:flex items-center gap-2 text-xs">
                    <a href="{{ route('dashboard') }}" class="bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border">Dashboard</a>
                    <a href="{{ route('status.antrean') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg">Status Antrean</a>
                    <a href="{{ route('member.profile') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg">Profil Saya</a>
                    <a href="{{ route('member.ai') }}" @class(['bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border' => request()->routeIs('member.ai*'), 'text-gray-400 hover:text-white px-4 py-2 rounded-lg' => ! request()->routeIs('member.ai*')])>
                        Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1.5 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                    </a>
                </nav>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center bg-dark-bg border border-dark-border text-lime-accent text-[10px] font-extrabold px-3 py-1.5 rounded-full uppercase">
                    {{ $user->membership_type }}
                </span>
                <div class="w-8 h-8 bg-dark-bg border border-dark-border rounded-full flex items-center justify-center text-lime-accent text-xs font-bold">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="text-xs">
                    <p class="font-bold leading-tight">{{ $user->name }}</p>
                    <p class="text-[10px] text-gray-500">ID: {{ $user->member_id }}</p>
                </div>
            </div>
            <nav class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full text-center text-xs md:hidden">
                <a href="{{ route('dashboard') }}" class="bg-dark-bg border border-dark-border text-lime-accent font-bold px-2 py-2 rounded-lg">Dashboard</a>
                <a href="{{ route('status.antrean') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Status Antrean</a>
                <a href="{{ route('member.profile') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Profil Saya</a>
                <a href="{{ route('member.ai') }}" @class(['bg-dark-bg border border-dark-border text-lime-accent font-bold px-2 py-2 rounded-lg' => request()->routeIs('member.ai*'), 'bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg' => ! request()->routeIs('member.ai*')])>
                    Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                </a>
            </nav>
        </div>

        <main class="p-4 md:p-6 space-y-6 bg-dark-card">
            @if (session('status') === 'check-in-created')
                <div class="bg-lime-accent/10 border border-lime-accent/30 text-lime-accent px-4 py-3 rounded-xl text-xs font-bold">Check-in berhasil dicatat.</div>
            @elseif (session('status') === 'check-out-completed')
                <div class="bg-lime-accent/10 border border-lime-accent/30 text-lime-accent px-4 py-3 rounded-xl text-xs font-bold">Check-out berhasil dicatat.</div>
            @endif

            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <p class="text-[10px] text-gray-500 uppercase font-bold">Status Membership</p>
                    <p class="text-sm font-black text-lime-accent mt-2">{{ $user->membership_status }}</p>
                    <p class="text-[11px] text-gray-400 mt-1">{{ $user->membership_type }}{{ $user->package_type ? ' · '.$user->package_type : '' }}</p>
                </div>
                <div class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <p class="text-[10px] text-gray-500 uppercase font-bold">Total Sesi Latihan</p>
                    <p class="text-2xl font-black mt-2">{{ $user->total_sessions }}</p>
                </div>
                <div class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <p class="text-[10px] text-gray-500 uppercase font-bold">Antrean Hari Ini</p>
                    <p class="text-2xl font-black mt-2">{{ $todayTicketCount }}</p>
                </div>
                <div class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <p class="text-[10px] text-gray-500 uppercase font-bold">Masa Membership</p>
                    <p class="text-sm font-black mt-2">
                        {{ $user->membership_expires_at?->format('d/m/Y') ?? 'Belum ditentukan' }}
                    </p>
                    @if ($membershipDaysRemaining !== null)
                        <p class="text-[11px] text-gray-400 mt-1">{{ $membershipDaysRemaining }} hari tersisa</p>
                    @endif
                </div>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-dark-inner border border-dark-border rounded-xl p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h1 class="text-lg font-black">Selamat datang, {{ $user->name }}</h1>
                                <p class="text-xs text-gray-400 mt-1">Pantau antrean, ketersediaan alat, dan aktivitas latihan Anda.</p>
                            </div>
                            <a href="{{ route('member.profile') }}" class="text-xs font-bold text-lime-accent hover:underline">Kelola profil</a>
                        </div>
                    </div>

                    <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <div>
                                <h2 class="text-sm font-black">Okupansi Zona</h2>
                                <p class="text-[11px] text-gray-400">Kapasitas dihitung dari check-in aktif.</p>
                            </div>
                            <a href="{{ route('status.antrean') }}" class="text-[11px] text-lime-accent font-bold">Lihat antrean</a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @forelse ($zones as $zone)
                                @php
                                    $occupancyPercent = $zone->max_capacity > 0
                                        ? min((int) round(($zone->occupancy_count / $zone->max_capacity) * 100), 100)
                                        : 0;
                                @endphp
                                <article class="bg-dark-card border border-dark-border rounded-lg p-4">
                                    <div class="flex justify-between gap-3">
                                        <div>
                                            <h3 class="text-xs font-bold">{{ $zone->name }}</h3>
                                            <p class="text-[10px] text-gray-500 mt-1">{{ $zone->active_equipment_count }} alat aktif</p>
                                        </div>
                                        <span class="text-xs font-black text-lime-accent">{{ $zone->occupancy_count }}/{{ $zone->max_capacity }}</span>
                                    </div>
                                    <div class="w-full bg-dark-inner h-2 rounded-full mt-3 overflow-hidden">
                                        <div class="bg-lime-accent h-full rounded-full" style="width: {{ $occupancyPercent }}%"></div>
                                    </div>
                                </article>
                            @empty
                                <p class="sm:col-span-2 text-xs text-gray-500 text-center py-6">Data zona belum tersedia.</p>
                            @endforelse
                        </div>
                    </section>

                    <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                        <div class="flex items-center justify-between gap-3 mb-4">
                            <div>
                                <h2 class="text-sm font-black">Peralatan &amp; Antrean Virtual</h2>
                                <p class="text-[11px] text-gray-400">Ambil satu tiket antrean aktif pada satu waktu.</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @forelse ($equipment as $item)
                                <article class="bg-dark-card border border-dark-border rounded-lg p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h3 class="text-xs font-bold">{{ $item->name }}</h3>
                                            <p class="text-[10px] text-gray-500 mt-1">{{ $item->gymZone->name }} · {{ $item->code }}</p>
                                        </div>
                                        <span class="text-[10px] text-gray-400">{{ $item->active_queue_count }}/{{ $item->queue_limit }} antrean</span>
                                    </div>
                                    <p class="text-[10px] text-gray-500 mt-2">Estimasi sesi: {{ $item->estimated_duration_minutes }} menit</p>
                                    <form method="POST" action="{{ route('member.queue.store') }}" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="equipment_id" value="{{ $item->id }}">
                                        <button type="submit" @disabled($activeTicket !== null || $item->active_queue_count >= $item->queue_limit) class="w-full bg-lime-accent text-black font-black px-4 py-2 rounded-lg text-[10px] uppercase disabled:opacity-40 disabled:cursor-not-allowed">
                                            Ambil antrean
                                        </button>
                                    </form>
                                </article>
                            @empty
                                <p class="md:col-span-2 text-xs text-gray-500 text-center py-6">Belum ada peralatan aktif.</p>
                            @endforelse
                        </div>
                        @error('equipment_id')
                            <p class="text-xs text-red-400 mt-3">{{ $message }}</p>
                        @enderror
                    </section>
                </div>

                <aside class="space-y-6">
                    <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                        <h2 class="text-sm font-black">Antrean Aktif</h2>
                        @if ($activeTicket)
                            <div class="bg-dark-card border border-lime-accent/30 rounded-lg p-4 mt-4">
                                <p class="text-[10px] text-gray-500 uppercase font-bold">Nomor tiket</p>
                                <p class="text-xl font-black text-lime-accent mt-1">{{ $activeTicket->equipment->code }}-{{ str_pad((string) $activeTicket->ticket_number, 2, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-xs font-bold mt-3">{{ $activeTicket->equipment->name }}</p>
                                <p class="text-[10px] text-gray-400">{{ $activeTicket->equipment->gymZone->name }} · {{ $activeTicket->status }}</p>
                                <a href="{{ route('status.antrean') }}" class="block text-center bg-dark-inner border border-dark-border text-xs font-bold rounded-lg px-3 py-2 mt-4">Pantau antrean</a>
                            </div>
                        @else
                            <p class="text-xs text-gray-500 mt-3">Anda belum memiliki antrean aktif.</p>
                        @endif
                    </section>

                    <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                        <h2 class="text-sm font-black">Status Check-in</h2>
                        @if ($activeCheckIn)
                            <p class="text-xs font-bold text-lime-accent mt-3">Sedang berada di {{ $activeCheckIn->gymZone?->name ?? 'gym' }}</p>
                            <p class="text-[10px] text-gray-400 mt-1">Check-in {{ $activeCheckIn->checked_in_at->format('H:i') }}</p>
                            <form method="POST" action="{{ route('member.check-ins.destroy') }}" class="mt-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-dark-card border border-dark-border text-xs font-bold px-4 py-2 rounded-lg">Check-out</button>
                            </form>
                        @else
                            <p class="text-xs text-gray-400 mt-2">Belum ada sesi check-in aktif.</p>
                            <form method="POST" action="{{ route('member.check-ins.store') }}" class="space-y-3 mt-4">
                                @csrf
                                <label for="gym_zone_id" class="block text-[10px] text-gray-400 font-bold">Pilih zona</label>
                                <select id="gym_zone_id" name="gym_zone_id" required class="w-full bg-dark-input border border-dark-border rounded-lg px-3 py-2 text-xs text-white">
                                    <option value="">Pilih zona gym</option>
                                    @foreach ($zones as $zone)
                                        <option value="{{ $zone->id }}" @selected(old('gym_zone_id') == $zone->id)>{{ $zone->name }} ({{ $zone->occupancy_count }}/{{ $zone->max_capacity }})</option>
                                    @endforeach
                                </select>
                                @error('gym_zone_id')
                                    <p class="text-xs text-red-400">{{ $message }}</p>
                                @enderror
                                <button type="submit" class="w-full bg-lime-accent text-black font-black px-4 py-2 rounded-lg text-[10px] uppercase">Check-in</button>
                            </form>
                        @endif
                    </section>

                    <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                        <h2 class="text-sm font-black">Paket Keanggotaan</h2>
                        <p class="text-xs text-lime-accent font-bold mt-3">{{ $user->membership_type }}</p>
                        <p class="text-[11px] text-gray-400 mt-1">Status: {{ $user->membership_status }}</p>
                        <p class="text-[11px] text-gray-400 mt-1">Berlaku sampai: {{ $user->membership_expires_at?->format('d/m/Y') ?? 'Belum ditentukan' }}</p>
                    </section>
                </aside>
            </section>
        </main>
    </div>
</body>
</html>
