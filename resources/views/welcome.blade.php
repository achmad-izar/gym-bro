<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYM BRO - Ultimate Gym Management & Queue System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkBg: '#121212',
                        cardBg: '#1E1E1E',
                        electricLime: '#CCFF00',
                        electricLimeHover: '#B3E600',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-darkBg text-white font-sans antialiased selection:bg-electricLime selection:text-black">

    <!-- Header / Navbar -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-darkBg/80 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="flex items-center space-x-2">
                <span class="text-2xl font-extrabold italic tracking-wider text-white">
                    GYM<span class="text-electricLime">BRO</span>
                </span>
            </a>

            <!-- Navigation Buttons -->
            <div class="flex items-center space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" 
                           class="px-5 py-2.5 rounded-lg bg-electricLime text-black font-bold hover:bg-electricLimeHover transition-all transform hover:-translate-y-0.5">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" 
                           class="px-4 py-2 text-sm font-semibold text-gray-300 hover:text-white transition-colors">
                            Masuk
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" 
                               class="px-5 py-2.5 rounded-lg bg-electricLime text-black font-bold text-sm hover:bg-electricLimeHover transition-all shadow-[0_0_15px_rgba(204,255,0,0.3)] hover:shadow-[0_0_25px_rgba(204,255,0,0.5)] transform hover:-translate-y-0.5">
                                Daftar Sekarang
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative pt-36 pb-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-electricLime/10 border border-electricLime/30 text-electricLime text-xs font-semibold tracking-wide uppercase">
                    🚀 Smart Gym & Virtual Queue System
                </div>
                <h1 class="text-5xl md:text-6xl font-extrabold text-white leading-tight">
                    LATIHAN TANPA <span class="text-electricLime underline decoration-wavy underline-offset-8">NGANTRE</span>, MAKSIMALKAN <span class="italic">GAINS</span>-MU!
                </h1>
                <p class="text-gray-400 text-lg">
                    Sistem manajemen gym modern dengan fitur antrean alat fitness virtual, pemantauan sesi real-time, dan manajemen membership khusus member GYM BRO.
                </p>
                
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-4">
                    <a href="{{ route('register') }}" 
                       class="px-8 py-4 bg-electricLime text-black font-extrabold text-center rounded-xl hover:bg-electricLimeHover shadow-[0_0_20px_rgba(204,255,0,0.4)] transition-all transform hover:-translate-y-1">
                        GASS JOIN SEKARANG!
                    </a>
                    <a href="#features" 
                       class="px-8 py-4 bg-cardBg text-white border border-white/10 font-bold text-center rounded-xl hover:bg-white/10 transition-all">
                        Pelajari Fitur
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-white/10">
                    <div>
                        <h4 class="text-2xl font-bold text-electricLime">50+</h4>
                        <p class="text-xs text-gray-400">Alat Fitness Premium</p>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-electricLime">0 Menit</h4>
                        <p class="text-xs text-gray-400">Waktu Buang Antrean</p>
                    </div>
                    <div>
                        <h4 class="text-2xl font-bold text-electricLime">100%</h4>
                        <p class="text-xs text-gray-400">Digital Automated</p>
                    </div>
                </div>
            </div>

            <!-- Graphic / Decorative Card -->
            <div class="relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-electricLime/30 to-purple-600/30 rounded-3xl blur-2xl"></div>
                <div class="relative bg-cardBg border border-white/10 rounded-3xl p-8 space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Antrean Saat Ini</span>
                        <span class="px-2.5 py-1 text-xs font-bold rounded bg-electricLime text-black">POWER RACK #01</span>
                    </div>

                    <div class="bg-darkBg rounded-2xl p-6 border border-white/5 space-y-4">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xs text-gray-400">Status Anda</p>
                                <p class="text-xl font-bold text-white">Nomor Antrean: <span class="text-electricLime">A-04</span></p>
                            </div>
                            <div class="w-12 h-12 rounded-full bg-electricLime/20 flex items-center justify-center text-electricLime font-bold">
                                ⏱️
                            </div>
                        </div>
                        <div class="w-full bg-white/10 h-2 rounded-full overflow-hidden">
                            <div class="bg-electricLime h-full w-3/4 animate-pulse"></div>
                        </div>
                        <p class="text-xs text-gray-400">Estimasi siap dalam <span class="text-white font-bold">~ 4 Menit</span></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-darkBg p-4 rounded-xl border border-white/5">
                            <p class="text-xs text-gray-400">Total Sesi Latihan</p>
                            <p class="text-lg font-bold text-white">24 Sesi</p>
                        </div>
                        <div class="bg-darkBg p-4 rounded-xl border border-white/5">
                            <p class="text-xs text-gray-400">Paket Aktif</p>
                            <p class="text-lg font-bold text-electricLime">GOLD MEMBER</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-cardBg/50 border-t border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-4">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white">
                    KENAPA HARUS <span class="text-electricLime">GYM BRO</span>?
                </h2>
                <p class="text-gray-400">Kami menggabungkan kenyamanan tempat latihan berkualitas tinggi dengan teknologi manajemen modern.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-cardBg p-8 rounded-2xl border border-white/10 hover:border-electricLime/50 transition-all group">
                    <div class="w-14 h-14 bg-electricLime/10 group-hover:bg-electricLime text-electricLime group-hover:text-black rounded-xl flex items-center justify-center text-2xl font-bold transition-all mb-6">
                        🎫
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Antrean Virtual</h3>
                    <p class="text-gray-400 text-sm">Ambil nomor antrean alat berat langsung dari smartphone-mu tanpa harus berdiri menunggu di samping alat.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-cardBg p-8 rounded-2xl border border-white/10 hover:border-electricLime/50 transition-all group">
                    <div class="w-14 h-14 bg-electricLime/10 group-hover:bg-electricLime text-electricLime group-hover:text-black rounded-xl flex items-center justify-center text-2xl font-bold transition-all mb-6">
                        ⚡
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Check-in Cepat</h3>
                    <p class="text-gray-400 text-sm">Proses masuk gym kilat dengan ID Member unik berbasis digital di akun profil kamu.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-cardBg p-8 rounded-2xl border border-white/10 hover:border-electricLime/50 transition-all group">
                    <div class="w-14 h-14 bg-electricLime/10 group-hover:bg-electricLime text-electricLime group-hover:text-black rounded-xl flex items-center justify-center text-2xl font-bold transition-all mb-6">
                        🏆
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Membership Flex</h3>
                    <p class="text-gray-400 text-sm">Pilihan paket fleksibel mulai dari harian, bulanan, hingga VIP dengan berbagai keunggulan eksklusif.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-10 border-t border-white/10 text-center text-gray-500 text-sm">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-lg font-bold italic text-white">
                GYM<span class="text-electricLime">BRO</span>
            </div>
            <p>&copy; 2026 GYM BRO Management System. All rights reserved.</p>
            <div class="flex space-x-6 text-gray-400">
                <a href="#" class="hover:text-electricLime">Privacy Policy</a>
                <a href="#" class="hover:text-electricLime">Terms of Service</a>
            </div>
        </div>
    </footer>

</body>
</html>