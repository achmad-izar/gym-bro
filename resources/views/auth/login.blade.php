<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GYMBRO - Login Management System</title>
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
                        'dark-input': '#1A1A1A',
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
<body class="bg-dark-bg text-white min-h-screen flex items-center justify-center p-4 md:p-8">

    <div class="w-full max-w-7xl bg-dark-card border border-dark-border rounded-xl shadow-2xl overflow-hidden relative">
        
        <!-- BROWSER HEADER BAR -->
        <div class="bg-dark-inner border-b border-dark-border px-4 py-3 flex items-center relative z-20">
            <div class="flex items-center space-x-2">
                <span class="w-3 h-3 bg-[#FF5F56] rounded-full inline-block"></span>
                <span class="w-3 h-3 bg-[#FFBD2E] rounded-full inline-block"></span>
                <span class="w-3 h-3 bg-[#27C93F] rounded-full inline-block"></span>
            </div>
            <div class="mx-auto w-full max-w-xs bg-dark-bg border border-dark-border rounded-md px-4 py-1 text-center text-xs text-gray-500">
                https://gymbro.id/login
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[750px]">
            
            <!-- LEFT COLUMN: BRANDING -->
            <div class="bg-dark-inner p-8 md:p-14 flex flex-col justify-between border-r border-dark-border relative overflow-hidden">
                <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-lime-accent opacity-5 rounded-full blur-3xl pointer-events-none"></div>

                <div>
                    <div class="flex items-center space-x-3 mb-12">
                        <div class="w-10 h-10 bg-lime-accent rounded-lg flex items-center justify-center font-black text-black">
                            <svg class="w-6 h-6 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 12h16M7 8v8M17 8v8"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-black tracking-wider text-white">GYMBRO</h1>
                            <p class="text-[9px] font-bold tracking-widest text-gray-400 uppercase">MANAGEMENT SYSTEM</p>
                        </div>
                    </div>

                    <div class="mb-10">
                        <span class="inline-block bg-dark-bg border border-dark-border text-lime-accent text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider mb-4">
                            Anti-Crowd System
                        </span>
                        <h2 class="text-3xl md:text-5xl font-black tracking-tight text-white leading-tight mb-4">
                            Latihan Tanpa <br>
                            <span class="text-lime-accent">Antre &amp; Sesak.</span>
                        </h2>
                        <p class="text-xs md:text-sm text-gray-400 leading-relaxed max-w-md">
                            Pantau okupansi lokasi secara real-time, pesan antrean alat secara virtual, dan dapatkan saran latihan pintar berbasis AI.
                        </p>
                    </div>
                </div>

                <div class="mt-12">
                    <p class="text-[11px] text-gray-600">&copy; 2026 GYM BRO. Integrated Laravel &amp; AI Platform.</p>
                </div>
            </div>

            <!-- RIGHT COLUMN: LOGIN FORM -->
            <div class="bg-dark-card p-8 md:p-14 flex flex-col justify-between">
                
                <div class="max-w-md w-full mx-auto my-auto">
                    <div class="mb-8">
                        <h2 class="text-2xl font-black text-white mb-1">Selamat Datang Kembali</h2>
                        <p class="text-xs text-gray-400">Masukan email dan kata sandi akun Anda untuk mengakses dashboard.</p>
                    </div>

                    <!-- Menampilkan Error Validasi Laravel jika Gagal Login -->
                    @if ($errors->any())
                        <div class="mb-4 bg-[#2a1212] border border-[#FF5F56] text-[#FF5F56] text-xs p-3 rounded-lg">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="space-y-5">
                        @csrf

                        <!-- FIELD: EMAIL (Wajib Sesuai Database) -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5">
                                Alamat Email Terdaftar
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com" 
                                    class="w-full bg-dark-input border border-dark-border rounded-lg pl-10 pr-4 py-3 text-xs text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent">
                            </div>
                        </div>

                        <!-- FIELD: PASSWORD -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5">
                                Kata Sandi
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </span>
                                <input type="password" name="password" required placeholder="••••••••••••" 
                                    class="w-full bg-dark-input border border-dark-border rounded-lg pl-10 pr-4 py-3 text-xs text-white placeholder-gray-600 focus:outline-none focus:border-lime-accent">
                            </div>
                        </div>

                        <!-- REMEMBER ME -->
                        <div class="flex items-center justify-between text-xs pt-1">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded bg-dark-input border-dark-border accent-lime-accent w-4 h-4">
                                <span class="text-gray-400">Ingat Saya di Perangkat Ini</span>
                            </label>
                        </div>

                        <!-- SUBMIT BUTTON -->
                        <div class="pt-2">
                            <button type="submit" 
                                class="w-full bg-lime-accent hover:bg-opacity-90 text-black font-extrabold py-3.5 px-4 rounded-lg tracking-wider text-xs uppercase transition shadow-[0_0_20px_rgba(204,255,0,0.25)]">
                                Masuk ke Dashboard
                            </button>
                        </div>

                    </form>

                    <div class="relative flex py-6 items-center">
                        <div class="flex-grow border-t border-dark-border"></div>
                        <span class="flex-shrink mx-4 text-[10px] text-gray-600 uppercase tracking-widest font-bold">Atau</span>
                        <div class="flex-grow border-t border-dark-border"></div>
                    </div>

                    <div class="text-center">
                        <p class="text-xs text-gray-400">
                            Belum memiliki akun member? 
                            <a href="{{ route('register') }}" class="font-bold text-lime-accent hover:underline">
                                Daftar Sekarang
                            </a>
                        </p>
                    </div>

                </div>

                <div class="flex justify-end pt-8">
                    <span class="bg-dark-inner border border-dark-border text-gray-500 text-[9px] font-bold px-2.5 py-1 rounded tracking-wider uppercase">
                        LR Layout: 50/50 Split
                    </span>
                </div>

            </div>

        </div>

    </div>

</body>
</html>