<div>
    {{-- ══════════════════════════════════════════════════
         FILTER PERIODE + EXPORT
    ══════════════════════════════════════════════════ --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex flex-wrap gap-3">

            {{-- Pilih Periode --}}
            <select wire:model.live="periode"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                <option value="harian">Harian</option>
                <option value="mingguan">Mingguan</option>
                <option value="bulanan">Bulanan</option>
                <option value="tahunan">Tahunan</option>
            </select>

            @if($periode === 'harian')
                <input wire:model.live="filterTanggal" type="date"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">

            @elseif($periode === 'mingguan')
                <select wire:model.live="filterMinggu"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @foreach(range(1, 52) as $minggu)
                        <option value="{{ $minggu }}">Minggu ke-{{ $minggu }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterTahun"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @foreach(range(date('Y') - 2, date('Y')) as $tahun)
                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                    @endforeach
                </select>

            @elseif($periode === 'bulanan')
                <select wire:model.live="filterBulan"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @foreach(range(1, 12) as $bln)
                        <option value="{{ str_pad($bln, 2, '0', STR_PAD_LEFT) }}">
                            {{ Carbon\Carbon::create()->month($bln)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
                <select wire:model.live="filterTahun"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @foreach(range(date('Y') - 2, date('Y')) as $tahun)
                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                    @endforeach
                </select>

            @elseif($periode === 'tahunan')
                <select wire:model.live="filterTahun"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @foreach(range(date('Y') - 2, date('Y')) as $tahun)
                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                    @endforeach
                </select>
            @endif

        </div>

        <div class="flex gap-2">
            <button wire:click="exportPdf"
                class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
                Export PDF
            </button>
            <button wire:click="exportExcel"
                class="flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export Excel
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         SUMMARY CARDS
    ══════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-500">Total Pemasukan</p>
            <p class="text-xl font-bold text-green-600 mt-1">Rp {{ number_format($summary['total_pemasukan'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-500">Total Pengeluaran</p>
            <p class="text-xl font-bold text-red-500 mt-1">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-500">Laba</p>
            <p class="text-xl font-bold text-blue-600 mt-1">Rp {{ number_format($summary['laba'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-500">Dana Darurat</p>
            <p class="text-xl font-bold text-yellow-600 mt-1">Rp {{ number_format($summary['dana_darurat'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-500">Laba Bersih</p>
            <p class="text-xl font-bold {{ $summary['laba_bersih'] >= 0 ? 'text-amber-600' : 'text-red-600' }} mt-1">
                Rp {{ number_format($summary['laba_bersih'], 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         GRAFIK TREN
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <h4 class="text-sm font-semibold text-gray-700 mb-4">Grafik Tren Keuangan</h4>
        <div id="chart-laporan-{{ $cabang }}"></div>
    </div>

    {{-- ══════════════════════════════════════════════════
         BREAKDOWN KATEGORI PENGELUARAN
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-5 py-3 border-b bg-gray-50">
            <h3 class="font-semibold text-gray-700 text-sm">Breakdown Pengeluaran Per Kategori</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">% dari Pengeluaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($breakdownKategori as $kategori => $total)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs
                                    {{ $kategori === 'Dana Darurat' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $kategori }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-medium {{ $total > 0 ? 'text-red-600' : 'text-gray-400' }}">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right text-gray-500">
                                @if($summary['total_pengeluaran'] > 0)
                                    {{ number_format(($total / $summary['total_pengeluaran']) * 100, 1) }}%
                                @else
                                    0%
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr class="bg-gray-50 font-semibold">
                        <td class="px-4 py-3 text-xs uppercase text-gray-600">Total</td>
                        <td class="px-4 py-3 text-right text-red-600">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right text-gray-500">100%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         TABEL DETAIL PEMASUKAN
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-5 py-3 border-b bg-gray-50 flex items-center justify-between">
            <h3 class="font-semibold text-gray-700 text-sm">Detail Pemasukan</h3>
            <span class="text-xs text-green-600 font-medium">{{ $pemasukanList->total() }} transaksi</span>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3">Memo</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pemasukanList as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right text-green-600 font-medium">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $item->memo ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-400">Belum ada data pemasukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($pemasukanList->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $pemasukanList->links() }}
        </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════
         TABEL DETAIL PENGELUARAN
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 border-b bg-gray-50 flex items-center justify-between">
            <h3 class="font-semibold text-gray-700 text-sm">Detail Pengeluaran</h3>
            <span class="text-xs text-red-500 font-medium">{{ $pengeluaranList->total() }} transaksi</span>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pengeluaranList as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs
                                {{ $item->kategori === 'Dana Darurat' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $item->kategori }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-red-500 font-medium">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $item->keterangan ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">Belum ada data pengeluaran</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($pengeluaranList->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $pengeluaranList->links() }}
        </div>
        @endif
    </div>
</div>

@script
<script>
    let chart = null;

    function renderChart(data) {
        const options = {
            chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'inherit' },
            series: [
                { name: 'Pemasukan',    data: data.map(d => d.pemasukan) },
                { name: 'Pengeluaran',  data: data.map(d => d.pengeluaran) },
                { name: 'Laba Bersih',  data: data.map(d => d.laba) },
            ],
            colors: ['#16a34a', '#dc2626', '#d97706'],
            xaxis: { categories: data.map(d => d.tanggal) },
            yaxis: { labels: { formatter: val => 'Rp ' + val.toLocaleString('id-ID') } },
            tooltip: { y: { formatter: val => 'Rp ' + val.toLocaleString('id-ID') } },
            legend: { position: 'top' },
            grid: { borderColor: '#f3f4f6' },
            plotOptions: { bar: { borderRadius: 4 } },
        };

        const el = document.getElementById('chart-laporan-{{ $cabang }}');
        if (chart) { chart.destroy(); }
        chart = new ApexCharts(el, options);
        chart.render();
    }

    $wire.on('updateChart', ({ data }) => { renderChart(data); });

    renderChart(@js($chartData));
</script>
@endscript