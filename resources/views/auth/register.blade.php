<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYMBRO - Register Member</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'lime-accent': '#CCFF00',
                        'dark-bg': '#0D0D0D',
                        'dark-card': '#121212',
                        'dark-inner': '#181818',
                        'dark-border': '#262626',
                        'dark-input': '#333333',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-dark-bg text-white min-h-screen flex items-center justify-center p-4">

    <!-- BROWSER MOCKUP CONTAINER -->
    <div class="w-full max-w-5xl bg-dark-card border border-dark-border rounded-xl shadow-2xl overflow-hidden">
        
        <!-- BROWSER HEADER BAR -->
        <div class="bg-dark-inner border-b border-dark-border px-4 py-3 flex items-center relative">
            <!-- Window Dots -->
            <div class="flex items-center space-x-2">
                <span class="w-3 h-3 bg-[#FF5F56] rounded-full inline-block"></span>
                <span class="w-3 h-3 bg-[#FFBD2E] rounded-full inline-block"></span>
                <span class="w-3 h-3 bg-[#27C93F] rounded-full inline-block"></span>
            </div>
            <!-- Address Bar -->
            <div class="mx-auto w-full max-w-lg bg-dark-bg border border-dark-border rounded-md px-4 py-1 text-center text-xs text-gray-500">
                https://gymbro.id/register
            </div>
        </div>

        <!-- FORM CONTENT CONTAINER -->
        <div class="p-8 md:p-12 max-w-3xl mx-auto">
            
            <!-- BRANDING LOGO & TITLE -->
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-lime-accent rounded-lg flex items-center justify-center font-black text-black">
                    <!-- Dumbbell Icon -->
                    <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 12h16M7 8v8M17 8v8"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-black tracking-wider text-white flex items-center gap-1">
                        GYMBRO
                    </h1>
                    <p class="text-[10px] font-bold tracking-wider text-gray-500 uppercase">
                        Anti-Crowd Gym Management System
                    </p>
                </div>
            </div>

            <!-- HEADER TEXT -->
            <div class="mb-8">
                <h2 class="text-2xl md:text-3xl font-extrabold text-white mb-1">
                    Buat Akun Member Baru
                </h2>
                <p class="text-xs text-gray-400">
                    Mulai nikmati latihan bebas antrean & pemantauan okupansi real-time
                </p>
            </div>

            <!-- Menampilkan Error Validasi Laravel jika ada kesalahan input -->
            @if ($errors->any())
                <div class="mb-6 bg-[#2a1212] border border-[#FF5F56] text-[#FF5F56] text-xs p-3 rounded-lg">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM START -->
            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <!-- FIELD: NAMA LENGKAP -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 mb-1">
                        Nama Lengkap Member
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap sesuai identitas" 
                        class="w-full bg-dark-inner border border-dark-border rounded-md px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent">
                </div>

                <!-- FIELD: EMAIL (Sudah disesuaikan name="email" agar sinkron dengan Controller & Database) -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 mb-1">
                        Alamat Email Aktif
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="contoh@email.com" 
                        class="w-full bg-dark-inner border border-dark-border rounded-md px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent">
                </div>

                <!-- FIELD: NOMOR TELEPON / WHATSAPP -->
                <div>
                    <label class="block text-xs font-semibold text-gray-300 mb-1">
                        Nomor WhatsApp Aktif
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890" 
                        class="w-full bg-dark-inner border border-dark-border rounded-md px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent">
                </div>

                <!-- FIELD: PASSWORD & KONFIRMASI (GRID 2 KOLOM) -->
                <div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">
                                Kata Sandi
                            </label>
                            <input type="password" name="password" required placeholder="••••••••" 
                                class="w-full bg-dark-inner border border-dark-border rounded-md px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">
                                Konfirmasi Kata Sandi
                            </label>
                            <input type="password" name="password_confirmation" required placeholder="••••••••" 
                                class="w-full bg-dark-inner border border-dark-border rounded-md px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent">
                        </div>
                    </div>
                    <p class="text-[11px] font-semibold text-[#27C93F] mt-1.5">
                        Kekuatan Kata Sandi: Sangat Baik
                    </p>
                </div>

                <!-- FIELD: PILIH PAKET LANGGANAN (3 OPTION CARDS) -->
                <div class="pt-2">
                    <label class="block text-xs font-semibold text-gray-300">
                        Pilih Paket Langganan Keunggulan (Opsional)
                    </label>
                    <p class="text-[11px] text-gray-500 mb-3">
                        Paket dapat diaktifkan atau diubah kapan saja setelah akun dibuatkan
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        
                        <!-- OPTION 1: 3 BULAN -->
                        <label class="cursor-pointer border border-dark-border rounded-lg p-3 bg-dark-inner flex items-center space-x-3 hover:border-gray-500 transition">
                            <input type="radio" name="package" value="3_months" class="accent-lime-accent">
                            <div>
                                <span class="block text-xs font-bold text-gray-300">3 BULAN</span>
                                <div class="flex items-baseline space-x-1 mt-0.5">
                                    <span class="text-sm font-extrabold text-white">Rp 500rb</span>
                                </div>
                                <span class="text-[10px] text-gray-500">Akses Standar</span>
                            </div>
                        </label>

                        <!-- OPTION 2: 6 BULAN (ACTIVE / HIGHLIGHTED) -->
                        <label class="cursor-pointer border-2 border-lime-accent rounded-lg p-3 bg-dark-inner flex items-center space-x-3 relative shadow-[0_0_15px_rgba(204,255,0,0.15)]">
                            <input type="radio" name="package" value="6_months" checked class="accent-lime-accent">
                            <div>
                                <span class="block text-xs font-extrabold text-lime-accent">6 BULAN</span>
                                <div class="flex items-baseline space-x-1 mt-0.5">
                                    <span class="text-sm font-extrabold text-white">Rp 1.0 Jt</span>
                                </div>
                                <span class="text-[10px] font-bold text-lime-accent">Paling Populer</span>
                            </div>
                        </label>

                        <!-- OPTION 3: 1 TAHUN -->
                        <label class="cursor-pointer border border-dark-border rounded-lg p-3 bg-dark-inner flex items-center space-x-3 hover:border-gray-500 transition">
                            <input type="radio" name="package" value="1_year" class="accent-lime-accent">
                            <div>
                                <span class="block text-xs font-bold text-gray-300">1 TAHUN</span>
                                <div class="flex items-baseline space-x-1 mt-0.5">
                                    <span class="text-sm font-extrabold text-white">Rp 2.0 Jt</span>
                                </div>
                                <span class="text-[10px] text-gray-500">Hemat Terbaik</span>
                            </div>
                        </label>

                    </div>
                </div>

                <!-- SUBMIT BUTTON -->
                <div class="pt-4">
                    <button type="submit" 
                        class="w-full bg-lime-accent hover:bg-opacity-90 text-black font-extrabold py-3 px-4 rounded-md tracking-wider text-xs uppercase transition shadow-[0_0_20px_rgba(204,255,0,0.3)]">
                        Daftar &amp; Buat Akun Sekarang
                    </button>
                </div>

            </form>

            <!-- FOOTER LINK -->
            <div class="text-center mt-8">
                <p class="text-xs text-gray-400">
                    Sudah memiliki akun member? 
                    <a href="{{ route('login') }}" class="font-bold text-lime-accent hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>

        </div>
    </div>

</body>
</html>