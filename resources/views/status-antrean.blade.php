<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GYMBRO - Status Antrean</title>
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
            <div class="w-full max-w-xs bg-dark-bg border border-dark-border rounded-md px-4 py-1 text-center text-[11px] text-gray-500">gymbro.id/member/status-antrean</div>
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
                    <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg">Dashboard</a>
                    <a href="{{ route('status.antrean') }}" class="bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border">Status Antrean</a>
                    <a href="{{ route('member.profile') }}" class="text-gray-400 hover:text-white px-4 py-2 rounded-lg">Profil Saya</a>
                    <a href="{{ route('member.ai') }}" @class(['bg-dark-bg text-lime-accent font-bold px-4 py-2 rounded-lg border border-dark-border' => request()->routeIs('member.ai*'), 'text-gray-400 hover:text-white px-4 py-2 rounded-lg' => ! request()->routeIs('member.ai*')])>
                        Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1.5 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                    </a>
                </nav>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center bg-dark-bg border border-dark-border text-lime-accent text-[10px] font-extrabold px-3 py-1.5 rounded-full uppercase">{{ $user->membership_type }}</span>
                <div class="w-8 h-8 bg-dark-bg border border-dark-border rounded-full flex items-center justify-center text-lime-accent text-xs font-bold">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                <div class="text-xs">
                    <p class="font-bold leading-tight">{{ $user->name }}</p>
                    <p class="text-[10px] text-gray-500">ID: {{ $user->member_id }}</p>
                </div>
            </div>
            <nav class="grid grid-cols-2 sm:grid-cols-4 gap-2 w-full text-center text-xs md:hidden">
                <a href="{{ route('dashboard') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Dashboard</a>
                <a href="{{ route('status.antrean') }}" class="bg-dark-bg border border-dark-border text-lime-accent font-bold px-2 py-2 rounded-lg">Status Antrean</a>
                <a href="{{ route('member.profile') }}" class="bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg">Profil Saya</a>
                <a href="{{ route('member.ai') }}" @class(['bg-dark-bg border border-dark-border text-lime-accent font-bold px-2 py-2 rounded-lg' => request()->routeIs('member.ai*'), 'bg-dark-card border border-dark-border text-gray-300 px-2 py-2 rounded-lg' => ! request()->routeIs('member.ai*')])>
                    Gymbro AI <span class="ml-1 rounded bg-lime-accent/15 px-1 py-0.5 text-[9px] font-black text-lime-accent">AI</span>
                </a>
            </nav>
        </div>

        <main class="p-4 md:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6 bg-dark-card">
            <div class="lg:col-span-2 space-y-6">
                @if (session('status') === 'queue-created')
                    <div class="bg-lime-accent/10 border border-lime-accent/30 text-lime-accent px-4 py-3 rounded-xl text-xs font-bold">Tiket antrean berhasil dibuat.</div>
                @elseif (session('status') === 'queue-cancelled')
                    <div class="bg-lime-accent/10 border border-lime-accent/30 text-lime-accent px-4 py-3 rounded-xl text-xs font-bold">Tiket antrean berhasil dibatalkan.</div>
                @endif

                @if ($activeTicket)
                    <section class="bg-dark-inner border border-lime-accent/40 rounded-xl p-5 md:p-6 shadow-[0_0_20px_rgba(204,255,0,0.05)]">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-6">
                            <div>
                                <span class="inline-block bg-lime-accent/10 border border-lime-accent text-lime-accent text-[10px] font-extrabold px-3 py-1 rounded-full uppercase mb-2">
                                    {{ str_replace('_', ' ', $activeTicket->status) }}
                                </span>
                                <h1 class="text-xl md:text-2xl font-black">Tiket Antrean Aktif</h1>
                                <p class="text-xs text-gray-400">Dibuat {{ $activeTicket->queued_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="bg-dark-card border border-dark-border px-6 py-2.5 rounded-xl text-center">
                                <span class="text-[10px] text-gray-500 block uppercase font-bold">Nomor Tiket</span>
                                <span class="text-2xl md:text-3xl font-black text-lime-accent">{{ $activeTicket->equipment->code }}-{{ str_pad((string) $activeTicket->ticket_number, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 bg-dark-card border border-dark-border rounded-xl mb-6">
                            <div>
                                <span class="text-[10px] text-gray-500 block uppercase font-bold">Alat Dituju</span>
                                <strong class="text-sm font-extrabold block mt-1">{{ $activeTicket->equipment->name }}</strong>
                                <span class="text-[10px] text-gray-400">{{ $activeTicket->equipment->gymZone->name }}</span>
                            </div>
                            <div class="sm:border-l sm:border-dark-border sm:pl-4">
                                <span class="text-[10px] text-gray-500 block uppercase font-bold">Antrean di Depan</span>
                                <strong class="text-sm font-extrabold block mt-1">{{ $aheadCount }}</strong>
                                <span class="text-[10px] text-gray-400">posisi {{ $activeTicket->status === \App\Models\QueueTicket::STATUS_WAITING ? $aheadCount + 1 : 'dipanggil' }}</span>
                            </div>
                            <div class="sm:border-l sm:border-dark-border sm:pl-4">
                                <span class="text-[10px] text-gray-500 block uppercase font-bold">Estimasi Tunggu</span>
                                <strong class="text-sm font-extrabold text-lime-accent block mt-1">{{ $estimatedWaitMinutes }} menit</strong>
                                <span class="text-[10px] text-gray-400">{{ $waitingCount }} tiket menunggu alat ini</span>
                            </div>
                        </div>

                        <div class="space-y-2 mb-6">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-gray-300 font-semibold">Progres antrean</span>
                                <span class="text-lime-accent font-bold text-[11px]">{{ $queueProgress }}%</span>
                            </div>
                            <div class="w-full bg-dark-card h-2.5 rounded-full overflow-hidden border border-dark-border">
                                <div class="bg-lime-accent h-full rounded-full" style="width: {{ $queueProgress }}%"></div>
                            </div>
                        </div>

                        @if (in_array($activeTicket->status, [\App\Models\QueueTicket::STATUS_WAITING, \App\Models\QueueTicket::STATUS_CALLED], true))
                            <form method="POST" action="{{ route('member.queue.destroy', $activeTicket) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-dark-card border border-[#FF5F56]/40 text-[#FF5F56] font-extrabold py-2.5 px-6 rounded-lg text-xs uppercase">Batalkan tiket antrean</button>
                            </form>
                        @endif
                    </section>
                @else
                    <section class="bg-dark-inner border border-dark-border rounded-xl p-6 text-center">
                        <h1 class="text-lg font-black">Belum ada antrean aktif</h1>
                        <p class="text-xs text-gray-400 mt-2">Pilih peralatan yang ingin Anda gunakan untuk mengambil tiket.</p>
                    </section>
                @endif

                <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <h2 class="text-sm font-black">Riwayat Antrean Hari Ini</h2>
                    <p class="text-[11px] text-gray-400 mt-1 mb-4">Tiket antrean Anda yang tercatat untuk tanggal {{ today()->format('d/m/Y') }}.</p>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-gray-500 border-b border-dark-border text-[10px] font-bold uppercase">
                                    <th class="py-3 px-3">No. Tiket</th>
                                    <th class="py-3 px-3">Peralatan</th>
                                    <th class="py-3 px-3">Waktu Ambil</th>
                                    <th class="py-3 px-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-dark-border text-gray-300">
                                @forelse ($queueHistory as $ticket)
                                    <tr>
                                        <td class="py-3.5 px-3 font-extrabold text-lime-accent">{{ $ticket->equipment->code }}-{{ str_pad((string) $ticket->ticket_number, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td class="py-3.5 px-3 font-bold">{{ $ticket->equipment->name }}</td>
                                        <td class="py-3.5 px-3 text-gray-400">{{ $ticket->queued_at->format('H:i') }}</td>
                                        <td class="py-3.5 px-3">
                                            <span @class([
                                                'text-[10px] font-bold px-2.5 py-1 rounded-full uppercase',
                                                'bg-lime-accent/10 text-lime-accent border border-lime-accent/30' => in_array($ticket->status, [\App\Models\QueueTicket::STATUS_WAITING, \App\Models\QueueTicket::STATUS_CALLED, \App\Models\QueueTicket::STATUS_IN_USE], true),
                                                'bg-green-500/10 text-green-400 border border-green-500/30' => $ticket->status === \App\Models\QueueTicket::STATUS_COMPLETED,
                                                'bg-red-500/10 text-red-400 border border-red-500/30' => $ticket->status === \App\Models\QueueTicket::STATUS_CANCELLED,
                                            ])>
                                                {{ str_replace('_', ' ', $ticket->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-gray-500">Belum ada riwayat antrean hari ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <h2 class="text-sm font-black mb-1">Ambil Antrean</h2>
                    <p class="text-[11px] text-gray-400 mb-4">Antrean yang sedang menunggu dibandingkan dengan kapasitas alat.</p>
                    <div class="space-y-3">
                        @forelse ($availableEquipment as $equipment)
                            <div class="bg-dark-card border border-dark-border p-3.5 rounded-lg">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="text-xs font-bold">{{ $equipment->name }}</p>
                                        <p class="text-[10px] text-gray-500 mt-1">{{ $equipment->gymZone->name }} · {{ $equipment->code }}</p>
                                    </div>
                                    <span class="text-[10px] text-gray-400">{{ $equipment->active_queue_count }}/{{ $equipment->queue_limit }}</span>
                                </div>
                                <form method="POST" action="{{ route('member.queue.store') }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">
                                    <button type="submit" @disabled($activeTicket !== null || $equipment->active_queue_count >= $equipment->queue_limit) class="w-full bg-lime-accent text-black font-black px-3 py-2 rounded-lg text-[10px] uppercase disabled:opacity-40 disabled:cursor-not-allowed">
                                        Ambil tiket
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-gray-500 text-center py-4">Belum ada peralatan aktif.</p>
                        @endforelse
                    </div>
                    @error('equipment_id')
                        <p class="text-xs text-red-400 mt-3">{{ $message }}</p>
                    @enderror
                </section>

                <section class="bg-dark-inner border border-dark-border rounded-xl p-5">
                    <h2 class="text-[10px] font-extrabold text-gray-400 uppercase mb-3">Ringkasan Member</h2>
                    <p class="text-xs font-bold">{{ $user->name }}</p>
                    <p class="text-[10px] text-gray-400 mt-1">{{ $user->membership_type }} · {{ $user->membership_status }}</p>
                    <p class="text-[10px] text-gray-500 mt-1">{{ $user->total_sessions }} sesi latihan tercatat</p>
                </section>
            </aside>
        </main>
    </div>
</body>
</html>
