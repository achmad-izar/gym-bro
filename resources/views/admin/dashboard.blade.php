@extends('layouts.admin')

@section('title', 'GYMBRO - Dashboard Admin')

@section('content')
    <section class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-widest text-lime-accent">Ringkasan Operasional</p>
            <h1 class="text-2xl font-black text-white mt-1">Dashboard Admin</h1>
            <p class="text-sm text-gray-400 mt-1">Data member, check-in, peralatan, dan antrean dari database.</p>
        </div>
        <p class="text-xs text-gray-400">{{ $currentTime->format('d/m/Y H:i') }} WIB</p>
    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Total Member</p>
            <p class="text-3xl font-black text-white mt-2">{{ $totalMembers }}</p>
        </article>
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Membership Aktif</p>
            <p class="text-3xl font-black text-lime-accent mt-2">{{ $activeMembers }}</p>
        </article>
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Menunggu Verifikasi</p>
            <p class="text-3xl font-black text-white mt-2">{{ $pendingMembers }}</p>
        </article>
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Check-in Aktif</p>
            <p class="text-3xl font-black text-white mt-2">{{ $activeCheckIns }}</p>
        </article>
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Antrean Aktif Hari Ini</p>
            <p class="text-3xl font-black text-white mt-2">{{ $activeQueueTickets }}</p>
        </article>
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Peralatan Aktif</p>
            <p class="text-3xl font-black text-white mt-2">{{ $totalEquipment }}</p>
        </article>
    </section>

    <section class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
            <div class="p-5 border-b border-dark-border">
                <h2 class="text-sm font-black">Okupansi Zona</h2>
                <p class="text-[11px] text-gray-400 mt-1">Jumlah check-in aktif dibanding kapasitas terdaftar.</p>
            </div>
            <div class="p-5 space-y-4">
                @forelse ($zones as $zone)
                    @php
                        $occupancyPercent = $zone->max_capacity > 0
                            ? min((int) round(($zone->occupancy_count / $zone->max_capacity) * 100), 100)
                            : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between gap-3 text-xs">
                            <span class="font-bold">{{ $zone->name }}</span>
                            <span class="text-gray-400">{{ $zone->occupancy_count }}/{{ $zone->max_capacity }} · {{ $zone->active_equipment_count }} alat</span>
                        </div>
                        <div class="w-full bg-dark-inner h-2 rounded-full mt-2 overflow-hidden">
                            <div class="bg-lime-accent h-full rounded-full" style="width: {{ $occupancyPercent }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 text-center py-6">Belum ada data zona gym.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
            <div class="p-5 border-b border-dark-border flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-black">Member Terbaru</h2>
                    <p class="text-[11px] text-gray-400 mt-1">Akun member yang terakhir terdaftar.</p>
                </div>
                <a href="{{ route('admin.members.index') }}" class="text-[11px] font-bold text-lime-accent">Semua member</a>
            </div>
            <div class="divide-y divide-dark-border">
                @forelse ($recentMembers as $member)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold truncate">{{ $member->name }}</p>
                            <p class="text-[10px] text-gray-500 truncate">{{ $member->email }} · {{ $member->member_id }}</p>
                        </div>
                        <span class="text-[10px] text-gray-400">{{ $member->membership_status }}</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 text-center py-8">Belum ada member terdaftar.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
        <div class="p-5 border-b border-dark-border">
            <h2 class="text-sm font-black">Aktivitas Antrean Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] uppercase text-gray-500 border-b border-dark-border">
                        <th class="p-4">Member</th>
                        <th class="p-4">Peralatan</th>
                        <th class="p-4">Waktu</th>
                        <th class="p-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse ($recentQueueTickets as $ticket)
                        <tr>
                            <td class="p-4">
                                <span class="font-bold">{{ $ticket->user->name }}</span>
                                <span class="block text-[10px] text-gray-500">{{ $ticket->user->member_id }}</span>
                            </td>
                            <td class="p-4">{{ $ticket->equipment->name }} · {{ $ticket->equipment->code }}</td>
                            <td class="p-4 text-gray-400">{{ $ticket->queued_at->format('d/m H:i') }}</td>
                            <td class="p-4 text-lime-accent">{{ str_replace('_', ' ', $ticket->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-gray-500">Belum ada aktivitas antrean.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
