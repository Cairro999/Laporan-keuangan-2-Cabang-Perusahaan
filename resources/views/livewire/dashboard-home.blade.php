<div>
    {{-- Tanggal --}}
    <p class="text-sm text-gray-400 mb-6">{{ Carbon\Carbon::today()->translatedFormat('l, d F Y') }}</p>

    {{-- ══════════════════════════════════════════════════
         RINGKASAN HARI INI
    ══════════════════════════════════════════════════ --}}
    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Ringkasan Hari Ini</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-8">

        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <div class="flex items-center justify-between mb-2">
                <p class="text-sm text-gray-500">Pemasukan Hari Ini</p>
                <span class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-green-600 mt-1">Rp {{ number_format($totalPemasukanHariIni, 0, ',', '.') }}</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-xs text-gray-500 mt-3 pt-3 border-t border-gray-100 tabular-nums">
                <span>Jatiwaringin: Rp {{ number_format($pemasukanHariIniJ, 0, ',', '.') }}</span>
                <span>Umbulharjo: Rp {{ number_format($pemasukanHariIniU, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <div class="flex items-center justify-between mb-2">
                <p class="text-sm text-gray-500">Pengeluaran Hari Ini</p>
                <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-red-500 mt-1">Rp {{ number_format($totalPengeluaranHariIni, 0, ',', '.') }}</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-xs text-gray-500 mt-3 pt-3 border-t border-gray-100 tabular-nums">
                <span>Jatiwaringin: Rp {{ number_format($pengeluaranHariIniJ, 0, ',', '.') }}</span>
                <span>Umbulharjo: Rp {{ number_format($pengeluaranHariIniU, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <div class="flex items-center justify-between mb-2">
                <p class="text-sm text-gray-500">Laba Bersih Hari Ini</p>
                <span class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold {{ $totalLabaHariIni >= 0 ? 'text-amber-600' : 'text-red-600' }} mt-1">
                Rp {{ number_format($totalLabaHariIni, 0, ',', '.') }}
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-xs text-gray-500 mt-3 pt-3 border-t border-gray-100 tabular-nums">
                <span>Jatiwaringin: Rp {{ number_format($labaHariIniJ, 0, ',', '.') }}</span>
                <span>Umbulharjo: Rp {{ number_format($labaHariIniU, 0, ',', '.') }}</span>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════
         RINGKASAN BULAN INI
    ══════════════════════════════════════════════════ --}}
    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Ringkasan Bulan Ini</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 2xl:grid-cols-5 gap-4 mb-8">

        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <p class="text-xs text-gray-500">Total Pemasukan</p>
            <p class="text-xl font-bold text-green-600 mt-1 tabular-nums">Rp {{ number_format($totalPemasukanBulan, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <p class="text-xs text-gray-500">Total Pengeluaran</p>
            <p class="text-xl font-bold text-red-500 mt-1 tabular-nums">Rp {{ number_format($totalPengeluaranBulan, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <p class="text-xs text-gray-500">Laba</p>
            <p class="text-xl font-bold {{ $totalLabaBulan >= 0 ? 'text-blue-600' : 'text-red-600' }} mt-1">
                Rp {{ number_format($totalLabaBulan, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <p class="text-xs text-gray-500">Dana Darurat</p>
            <p class="text-xl font-bold text-yellow-600 mt-1">Rp {{ number_format($danaDaruratBulanIni, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Total: Rp {{ number_format($danaDaruratTotal, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <p class="text-xs text-gray-500">Laba Bersih</p>
            <p class="text-xl font-bold {{ $totalLabaBersihBulan >= 0 ? 'text-amber-600' : 'text-red-600' }} mt-1">
                Rp {{ number_format($totalLabaBersihBulan, 0, ',', '.') }}
            </p>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════
         TARGET OMZET & INFO MENU
    ══════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

        {{-- Target Progress --}}
        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-semibold text-gray-700">Target Omzet Bulan Ini</h4>
                <a href="{{ route('target.index') }}" class="text-xs text-red-600 hover:underline">Set Target →</a>
            </div>
            <div class="space-y-4">
                {{-- Jatiwaringin --}}
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Jatiwaringin</span>
                        <span class="font-semibold {{ $progressJ >= 100 ? 'text-green-600' : 'text-amber-600' }}">{{ $progressJ }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5" role="progressbar" aria-label="Target omzet Jatiwaringin" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ min(100, $progressJ) }}">
                        <div class="h-2.5 rounded-full transition-all duration-500 {{ $progressJ >= 100 ? 'bg-green-500' : 'bg-amber-500' }}"
                            style="width: {{ min(100, $progressJ) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">
                        Rp {{ number_format($pemasukanBulanJ, 0, ',', '.') }}
                        @if($targetJ > 0) / Rp {{ number_format($targetJ, 0, ',', '.') }} @else <span class="italic">(belum ada target)</span> @endif
                    </p>
                </div>
                {{-- Umbulharjo --}}
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Umbulharjo</span>
                        <span class="font-semibold {{ $progressU >= 100 ? 'text-green-600' : 'text-amber-600' }}">{{ $progressU }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5" role="progressbar" aria-label="Target omzet Umbulharjo" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ min(100, $progressU) }}">
                        <div class="h-2.5 rounded-full transition-all duration-500 {{ $progressU >= 100 ? 'bg-green-500' : 'bg-amber-500' }}"
                            style="width: {{ min(100, $progressU) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">
                        Rp {{ number_format($pemasukanBulanU, 0, ',', '.') }}
                        @if($targetU > 0) / Rp {{ number_format($targetU, 0, ',', '.') }} @else <span class="italic">(belum ada target)</span> @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Info Menu --}}
        <div class="bg-white rounded-xl p-5 border border-gray-200 hover:border-gray-300 transition-colors duration-200" data-aos="fade-up">
            <h4 class="font-semibold text-gray-700 mb-4">Info Menu</h4>
            <div class="grid grid-cols-2 gap-4">
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-2xl font-bold text-gray-800">{{ $totalMenuJ }}</p>
                    <p class="text-xs text-gray-500 mt-1">Menu Jatiwaringin</p>
                    @if($menuHabisJ > 0)
                        <p class="text-xs text-red-500 mt-1">{{ $menuHabisJ }} habis</p>
                    @else
                        <p class="text-xs text-green-500 mt-1">Semua tersedia</p>
                    @endif
                </div>
                <div class="text-center p-3 bg-gray-50 rounded-lg">
                    <p class="text-2xl font-bold text-gray-800">{{ $totalMenuU }}</p>
                    <p class="text-xs text-gray-500 mt-1">Menu Umbulharjo</p>
                    @if($menuHabisU > 0)
                        <p class="text-xs text-red-500 mt-1">{{ $menuHabisU }} habis</p>
                    @else
                        <p class="text-xs text-green-500 mt-1">Semua tersedia</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════
         GRAFIK 7 HARI TERAKHIR
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5" data-aos="fade-up">
        <div class="flex items-center justify-between mb-4">
            <h4 class="text-sm font-semibold text-gray-700">Tren Keuangan 7 Hari Terakhir</h4>
            <div class="flex gap-3 text-xs text-gray-400">
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span>Pemasukan</span>
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>Pengeluaran</span>
                <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>Laba</span>
            </div>
        </div>
        <div id="chart-dashboard" role="img" aria-label="Grafik tren pemasukan, pengeluaran, dan laba tujuh hari terakhir"></div>
    </div>
</div>

@script
<script>
    let chartDashboard = null;

    function renderDashboardChart(data) {
        const options = {
            chart: {
                type: 'area',
                height: 280,
                toolbar: { show: false },
                fontFamily: 'inherit',
            },
            series: [
                {
                    name: 'Pemasukan',
                    data: data.map(d => d.pemasukan)
                },
                {
                    name: 'Pengeluaran',
                    data: data.map(d => d.pengeluaran)
                },
                {
                    name: 'Laba',
                    data: data.map(d => d.laba)
                },
            ],
            colors: ['#16a34a', '#dc2626', '#d97706'],
            xaxis: {
                categories: data.map(d => d.tanggal),
                labels: { style: { fontSize: '12px' } },
            },
            yaxis: {
                labels: {
                    formatter: val => 'Rp ' + val.toLocaleString('id-ID')
                }
            },
            tooltip: {
                y: {
                    formatter: val => 'Rp ' + val.toLocaleString('id-ID')
                }
            },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.02 }
            },
            legend: { show: false }, // legenda custom di atas sudah ada
            stroke: { curve: 'smooth', width: 2 },
            grid: { borderColor: '#f3f4f6' },
        };

        const el = document.getElementById('chart-dashboard');
        if (chartDashboard) { chartDashboard.destroy(); }
        chartDashboard = new ApexCharts(el, options);
        chartDashboard.render();
    }

    $wire.on('updateDashboardChart', ({ data }) => {
        renderDashboardChart(data);
    });

    renderDashboardChart(@js($chartData));
</script>
@endscript
