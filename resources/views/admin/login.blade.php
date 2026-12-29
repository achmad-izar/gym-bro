<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYMBRO - Admin Secure Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'lime-accent': '#CCFF00',
                        'dark-bg': '#0D0D0D',
                        'dark-card': '#141414',
                        'dark-border': '#222222',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="h-full bg-dark-bg text-white flex items-center justify-center p-4">

    <!-- Container Utama -->
    <div class="w-full max-w-md bg-dark-card border border-dark-border rounded-2xl shadow-2xl p-8 relative overflow-hidden">
        
        <!-- Indikator SSL / Secure Top Right -->
        <div class="absolute top-4 right-6 flex items-center space-x-1.5 text-[10px] text-gray-400 font-mono">
            <span class="w-2 h-2 rounded-full bg-[#27C93F] animate-pulse"></span>
            <span>SECURE SSL</span>
        </div>

        <!-- Header Logo & Title -->
        <div class="mb-8">
            <div class="flex items-center space-x-2.5 mb-4">
                <div class="w-8 h-8 bg-lime-accent rounded-lg flex items-center justify-center font-black text-black">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 12h16M7 8v8M17 8v8"></path></svg>
                </div>
                <span class="text-lg font-black tracking-wider text-white">GYMBRO</span>
            </div>
            <div class="inline-block bg-lime-accent/10 border border-lime-accent/20 text-lime-accent text-[9px] font-extrabold px-2 py-0.5 rounded uppercase tracking-widest mb-2">
                Administration Portal
            </div>
            <h1 class="text-xl font-black text-white">Masuk Sesi Pengelola</h1>
            <p class="text-xs text-gray-400 mt-1">Autentikasi kredensial keamanan tingkat lanjut</p>
        </div>

        <!-- Session Status (Jika ada error login) -->
        @if ($errors->any())
            <div class="mb-4 bg-red-500/10 border border-red-500/30 text-red-400 text-xs p-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form Login -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Input Email / Username -->
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Email atau Username Admin</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@gymbro.id atau username" 
                        class="w-full bg-dark-bg border border-dark-border rounded-xl pl-10 pr-4 py-3 text-xs text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent transition">
                </div>
            </div>

            <!-- Input Password -->
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Kata Sandi Admin</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </span>
                    <input type="password" name="password" required placeholder="••••••••••••" 
                        class="w-full bg-dark-bg border border-dark-border rounded-xl pl-10 pr-10 py-3 text-xs text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent transition">
                    <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-500 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </span>
                </div>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="w-full bg-lime-accent text-black font-black text-xs py-3.5 rounded-xl uppercase tracking-wider hover:opacity-90 transition shadow-lg shadow-lime-accent/10 mt-2">
                Autentikasi Masuk Admin
            </button>
        </form>

        <!-- Footer / Link Kembali -->
        <div class="mt-8 pt-6 border-t border-dark-border text-center">
            <p class="text-[10px] text-gray-600 mb-2">Akses dipantau dan dilindungi oleh Laravel Security Middleware</p>
            <a href="/" class="text-xs text-lime-accent hover:underline font-bold inline-flex items-center space-x-1">
                <span>← Kembali ke Halaman Login Member Utama</span>
            </a>
        </div>

    </div>

</body>
</html>