<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Ampera Amak</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #7f1d1d 0%, #dc2626 50%, #b91c1c 100%);">

    <div class="w-full max-w-5xl mx-4 grid grid-cols-1 md:grid-cols-2 shadow-2xl rounded-3xl overflow-hidden">

        {{-- Sisi Kiri --}}
        <div class="hidden md:flex flex-col justify-between p-10 text-white" style="background: rgba(0,0,0,0.25);">
            <div>
                <img src="{{ asset('images/logo.webp') }}" alt="Ampera Amak" class="h-16 w-auto mb-8">
                <h1 class="text-3xl font-bold font-heading leading-tight mb-4">
                    Sistem Manajemen<br>Ampera Amak
                </h1>
                <p class="text-red-200 text-sm leading-relaxed">
                    Kelola menu, keuangan, dan laporan seluruh cabang dalam satu dashboard terintegrasi.
                </p>
            </div>
            <div class="space-y-3">
                <div class="flex items-center gap-3 text-sm text-red-100">
                    <span class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-xs">✓</span>
                    Pencatatan keuangan harian
                </div>
                <div class="flex items-center gap-3 text-sm text-red-100">
                    <span class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-xs">✓</span>
                    Laporan & grafik otomatis
                </div>
                <div class="flex items-center gap-3 text-sm text-red-100">
                    <span class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center text-xs">✓</span>
                    Kelola 2 cabang sekaligus
                </div>
            </div>
        </div>

        {{-- Sisi Kanan --}}
        <div class="bg-white p-10 flex flex-col justify-center">
            <div class="mb-8">
                <img src="{{ asset('images/logo.webp') }}" alt="Ampera Amak" class="h-12 w-auto mb-6 md:hidden">
                <h2 class="text-2xl font-bold text-gray-800 font-heading">Selamat Datang</h2>
                <p class="text-gray-400 text-sm mt-1">Masuk ke dashboard admin Ampera Amak</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition bg-gray-50"
                            placeholder="Gmail Anda">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" required
                            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition bg-gray-50"
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-red-600 focus:ring-red-400">
                        Ingat saya
                    </label>
                </div>

                {{-- Tombol Login --}}
                <button type="submit"
                    class="w-full py-3 rounded-xl text-white font-semibold text-sm transition-all duration-200 hover:opacity-90 hover:shadow-lg active:scale-95"
                    style="background: linear-gradient(135deg, #dc2626, #7f1d1d);">
                    Masuk ke Dashboard
                </button>

            </form>

            <p class="text-center text-xs text-gray-400 mt-8">
                © {{ date('Y') }} Ampera Amak. All rights reserved.
            </p>
        </div>

    </div>

</body>
</html>