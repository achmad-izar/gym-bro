@extends('layouts.admin')

@section('title', 'GYMBRO - Manajemen Member')

@section('content')
    <section>
        <p class="text-[10px] font-extrabold uppercase tracking-widest text-lime-accent">Data Keanggotaan</p>
        <h1 class="text-2xl font-black text-white mt-1">Manajemen Member</h1>
        <p class="text-sm text-gray-400 mt-1">Daftar dan status keanggotaan yang tersimpan di database.</p>
    </section>

    @if (session('status'))
        <div class="rounded-xl border border-lime-accent/30 bg-lime-accent/10 px-4 py-3 text-xs font-bold text-lime-accent">
            {{ session('status') }}
        </div>
    @endif

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Total Member</p>
            <p class="text-3xl font-black mt-2">{{ $totalMember }}</p>
        </article>
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Membership Aktif</p>
            <p class="text-3xl font-black text-lime-accent mt-2">{{ $aktifMember }}</p>
        </article>
        <article class="bg-dark-card p-5 rounded-xl border border-dark-border">
            <p class="text-xs text-gray-400">Menunggu Verifikasi</p>
            <p class="text-3xl font-black mt-2">{{ $pendingMember }}</p>
        </article>
    </section>

    <section class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
        <div class="p-5 border-b border-dark-border flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-black">Daftar Member</h2>
                <p class="text-[11px] text-gray-400 mt-1">{{ $members->total() }} hasil ditemukan</p>
            </div>
            <form method="GET" action="{{ route('admin.members.index') }}" class="flex gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Nama, email, atau ID" class="bg-dark-bg border border-dark-border rounded-lg px-3 py-2 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-lime-accent">
                <button type="submit" class="bg-lime-accent text-black font-black px-4 py-2 rounded-lg text-xs">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-dark-border text-[10px] text-gray-400 uppercase bg-dark-bg/50">
                        <th class="p-4">Member</th>
                        <th class="p-4">Kontak</th>
                        <th class="p-4">Membership</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Sesi</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border text-xs text-white">
                    @forelse ($members as $member)
                        <tr class="hover:bg-dark-bg/30">
                            <td class="p-4">
                                <p class="font-bold">{{ $member->name }}</p>
                                <p class="text-[10px] text-gray-500 mt-1">{{ $member->member_id }}</p>
                            </td>
                            <td class="p-4">
                                <p>{{ $member->email }}</p>
                                <p class="text-[10px] text-gray-500 mt-1">{{ $member->phone ?: 'Nomor telepon belum diisi' }}</p>
                            </td>
                            <td class="p-4">
                                <p>{{ $member->membership_type }}</p>
                                <p class="text-[10px] text-gray-500 mt-1">{{ $member->membership_expires_at?->format('d/m/Y') ?? 'Tanggal berakhir belum ditentukan' }}</p>
                            </td>
                            <td class="p-4">
                                <span @class([
                                    'px-2 py-1 text-[10px] rounded-full border font-bold',
                                    'bg-lime-accent/10 text-lime-accent border-lime-accent/30' => $member->membership_status === 'Aktif',
                                    'bg-yellow-500/10 text-yellow-400 border-yellow-500/30' => $member->membership_status === 'Pending',
                                    'bg-dark-inner text-gray-300 border-dark-border' => ! in_array($member->membership_status, ['Aktif', 'Pending'], true),
                                ])>{{ $member->membership_status }}</span>
                            </td>
                            <td class="p-4 text-right font-bold">{{ $member->total_sessions }}</td>
                            <td class="p-4 text-right">
                                @if ($member->membership_status !== 'Aktif')
                                    <form action="{{ route('admin.members.activate', $member) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="bg-lime-accent text-black font-black px-3 py-1.5 rounded-lg text-[11px] hover:opacity-90 transition">
                                            Aktifkan
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.members.deactivate', $member) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Nonaktifkan membership {{ $member->name }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="border border-red-500/30 bg-red-500/10 text-red-400 font-bold px-3 py-1.5 rounded-lg text-[11px] hover:bg-red-500/20 transition">
                                            Nonaktifkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">
                                {{ $search ? 'Tidak ada member yang cocok dengan pencarian.' : 'Belum ada data member.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($members->hasPages())
            <nav class="p-4 border-t border-dark-border flex items-center justify-between text-xs" aria-label="Navigasi halaman member">
                @if ($members->previousPageUrl())
                    <a href="{{ $members->previousPageUrl() }}" class="bg-dark-inner border border-dark-border text-gray-300 px-3 py-2 rounded-lg hover:text-white">Sebelumnya</a>
                @else
                    <span class="bg-dark-inner border border-dark-border text-gray-600 px-3 py-2 rounded-lg">Sebelumnya</span>
                @endif
                <span class="text-gray-400">Halaman {{ $members->currentPage() }} dari {{ $members->lastPage() }}</span>
                @if ($members->nextPageUrl())
                    <a href="{{ $members->nextPageUrl() }}" class="bg-dark-inner border border-dark-border text-gray-300 px-3 py-2 rounded-lg hover:text-white">Berikutnya</a>
                @else
                    <span class="bg-dark-inner border border-dark-border text-gray-600 px-3 py-2 rounded-lg">Berikutnya</span>
                @endif
            </nav>
        @endif
    </section>
@endsection