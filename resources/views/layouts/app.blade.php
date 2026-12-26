<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Ampera Amak Admin' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body class="bg-gray-50">

    {{-- ══════════════════════════════════════════════════
         TOAST NOTIFICATION (Fixed Top Right)
    ══════════════════════════════════════════════════ --}}
    <div
        x-data="{
            toasts: [],
            add(toast) {
                const id = Date.now();
                this.toasts.push({ id, ...toast, visible: false, removing: false });
                this.$nextTick(() => {
                    const t = this.toasts.find(t => t.id === id);
                    if (t) t.visible = true;
                });
                setTimeout(() => this.remove(id), 4000);
            },
            remove(id) {
                const t = this.toasts.find(t => t.id === id);
                if (!t) return;
                t.removing = true;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }
        }"
        @toast-success.window="add({ type: 'success', message: $event.detail.message })"
        @toast-error.window="add({ type: 'error', message: $event.detail.message })"
        @toast-warning.window="add({ type: 'warning', message: $event.detail.message })"
        @toast-info.window="add({ type: 'info', message: $event.detail.message })"
        class="fixed top-5 right-5 z-[9999] flex flex-col gap-3 w-full max-w-sm"
        style="pointer-events: none;"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                :class="{
                    'translate-x-0 opacity-100': toast.visible && !toast.removing,
                    'translate-x-full opacity-0': !toast.visible || toast.removing,
                    'bg-green-50 border-green-200': toast.type === 'success',
                    'bg-red-50 border-red-200': toast.type === 'error',
                    'bg-amber-50 border-amber-200': toast.type === 'warning',
                    'bg-blue-50 border-blue-200': toast.type === 'info',
                }"
                class="flex items-center w-full p-4 rounded-xl border shadow-lg transition-all duration-300 ease-in-out"
                style="pointer-events: auto;"
                role="alert"
            >
                {{-- Icon --}}
                <div
                    :class="{
                        'bg-green-100 text-green-600': toast.type === 'success',
                        'bg-red-100 text-red-600': toast.type === 'error',
                        'bg-amber-100 text-amber-600': toast.type === 'warning',
                        'bg-blue-100 text-blue-600': toast.type === 'info',
                    }"
                    class="inline-flex items-center justify-center shrink-0 w-8 h-8 rounded-lg"
                >
                    <svg x-show="toast.type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <svg x-show="toast.type === 'error'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <svg x-show="toast.type === 'warning'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    <svg x-show="toast.type === 'info'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

                {{-- Message --}}
                <div class="ms-3 flex-1">
                    <p
                        :class="{
                            'text-green-800': toast.type === 'success',
                            'text-red-800': toast.type === 'error',
                            'text-amber-800': toast.type === 'warning',
                            'text-blue-800': toast.type === 'info',
                        }"
                        class="text-sm font-medium"
                        x-text="toast.message"
                    ></p>
                </div>

                {{-- Close Button --}}
                <button
                    @click="remove(toast.id)"
                    :class="{
                        'text-green-500 hover:bg-green-100': toast.type === 'success',
                        'text-red-500 hover:bg-red-100': toast.type === 'error',
                        'text-amber-500 hover:bg-amber-100': toast.type === 'warning',
                        'text-blue-500 hover:bg-blue-100': toast.type === 'info',
                    }"
                    class="ms-3 flex items-center justify-center w-7 h-7 rounded-lg transition-colors duration-150"
                    aria-label="Close"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    {{-- Sidebar --}}
    <aside id="sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0"
        aria-label="Sidebar">
        <div class="h-full px-3 py-4 overflow-y-auto bg-pattern-hero flex flex-col">

            {{-- Logo --}}
            <div class="flex items-center px-2 py-4 mb-4">
                <img src="{{ asset('images/logo.webp') }}" alt="Ampera Amak" class="w-full h-auto object-contain">
            </div>

            {{-- Menu Utama --}}
            <ul class="space-y-2 flex-1">

                {{-- Dashboard --}}
                <li class="bg-white/10 rounded-xl overflow-hidden">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 text-white hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('dashboard') ? 'bg-white/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="text-sm font-medium">Dashboard</span>
                    </a>
                </li>

                {{-- Cabang Jatiwaringin --}}
                <li class="bg-white/10 rounded-xl overflow-hidden">
                    <button type="button"
                        class="flex items-center justify-between w-full px-3 py-2.5 text-white hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        data-collapse-toggle="menu-jatiwaringin">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="text-sm font-medium">Jatiwaringin</span>
                        </div>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul id="menu-jatiwaringin" class="hidden border-t border-white/10 bg-white/5">
                        <li><a href="{{ route('menu.jatiwaringin') }}" class="block px-10 py-2 text-sm text-red-200 hover:text-white hover:bg-white/10">Menu</a></li>
                        <li><a href="{{ route('keuangan.jatiwaringin') }}" class="block px-10 py-2 text-sm text-red-200 hover:text-white hover:bg-white/10">Keuangan</a></li>
                        <li><a href="{{ route('laporan.jatiwaringin') }}" class="block px-10 py-2 text-sm text-red-200 hover:text-white hover:bg-white/10">Laporan</a></li>
                    </ul>
                </li>

                {{-- Cabang Umbulharjo --}}
                <li class="bg-white/10 rounded-xl overflow-hidden">
                    <button type="button"
                        class="flex items-center justify-between w-full px-3 py-2.5 text-white hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        data-collapse-toggle="menu-umbulharjo">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="text-sm font-medium">Umbulharjo</span>
                        </div>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <ul id="menu-umbulharjo" class="hidden border-t border-white/10 bg-white/5">
                        <li><a href="{{ route('menu.umbulharjo') }}" class="block px-10 py-2 text-sm text-red-200 hover:text-white hover:bg-white/10">Menu</a></li>
                        <li><a href="{{ route('keuangan.umbulharjo') }}" class="block px-10 py-2 text-sm text-red-200 hover:text-white hover:bg-white/10">Keuangan</a></li>
                        <li><a href="{{ route('laporan.umbulharjo') }}" class="block px-10 py-2 text-sm text-red-200 hover:text-white hover:bg-white/10">Laporan</a></li>
                    </ul>
                </li>

                {{-- Target Omzet --}}
                <li class="bg-white/10 rounded-xl overflow-hidden">
                    <a href="{{ route('target.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 text-white hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('target.index') ? 'bg-white/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span class="text-sm font-medium">Target Omzet</span>
                    </a>
                </li>

                {{-- Laporan Gabungan --}}
                <li class="bg-white/10 rounded-xl overflow-hidden">
                    <a href="{{ route('laporan.gabungan') }}"
                        class="flex items-center gap-3 px-3 py-2.5 text-white hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('laporan.gabungan') ? 'bg-white/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-sm font-medium">Laporan Gabungan</span>
                    </a>
                </li>

                {{-- Manajemen User --}}
                @role('owner')
                <li class="bg-white/10 rounded-xl overflow-hidden">
                    <a href="{{ route('user.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 text-white hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white {{ request()->routeIs('user.index') ? 'bg-white/20' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="text-sm font-medium">Manajemen User</span>
                    </a>
                </li>
                @endrole

            </ul>

            {{-- Logout --}}
            <div class="border-t border-white/30 pt-4 mt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-3 w-full px-3 py-2 rounded-lg text-white hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="text-sm font-medium">Logout</span>
                    </button>
                </form>
            </div>

        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="sm:ml-64 min-h-screen">

        {{-- Topbar --}}
        <nav class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between shadow-sm">
            <button data-drawer-target="sidebar" data-drawer-toggle="sidebar" type="button" aria-label="Buka navigasi" aria-controls="sidebar"
                class="sm:hidden text-gray-500 hover:text-gray-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600 rounded-lg p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <h2 class="text-gray-700 font-semibold">{{ $title ?? 'Dashboard' }}</h2>
            <span class="text-sm text-gray-500 truncate ml-4">{{ auth()->user()->name ?? '' }}</span>
        </nav>

        {{-- Page Content --}}
        <main id="main-content" class="p-4 sm:p-6">
            {{ $slot }}
        </main>

    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 600,
            once: true,
            easing: 'ease-out-cubic'
        });
    </script>

</body>

</html>
