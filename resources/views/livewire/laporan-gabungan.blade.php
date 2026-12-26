<div>
    {{-- ══════════════════════════════════════════════════
         FILTER PERIODE + EXPORT
    ══════════════════════════════════════════════════ --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex flex-wrap gap-3">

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
         GRAND TOTAL CARDS
    ══════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Total Pemasukan</p>
            <p class="text-xl font-bold text-green-600">Rp {{ number_format($grandPemasukan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Total Pengeluaran</p>
            <p class="text-xl font-bold text-red-500">Rp {{ number_format($grandPengeluaran, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Laba</p>
            <p class="text-xl font-bold text-blue-600">Rp {{ number_format($grandLaba, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Dana Darurat</p>
            <p class="text-xl font-bold text-yellow-600">Rp {{ number_format($grandDanaDarurat, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <p class="text-xs text-gray-400 mb-1">Laba Bersih</p>
            <p class="text-xl font-bold {{ $grandLabaBersih >= 0 ? 'text-amber-600' : 'text-red-600' }}">
                Rp {{ number_format($grandLabaBersih, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         PERBANDINGAN PER CABANG
    ══════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <h4 class="font-semibold text-gray-700 mb-3 pb-2 border-b">Jatiwaringin</h4>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Pemasukan</span>
                    <span class="text-green-600 font-medium">Rp {{ number_format($totalPemasukanJ, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Pengeluaran</span>
                    <span class="text-red-500 font-medium">Rp {{ number_format($totalPengeluaranJ, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Laba</span>
                    <span class="text-blue-600 font-medium">Rp {{ number_format($totalLabaJ, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Dana Darurat</span>
                    <span class="text-yellow-600 font-medium">Rp {{ number_format($danaDaruratJ, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm border-t pt-2">
                    <span class="text-gray-700 font-semibold">Laba Bersih</span>
                    <span class="{{ $totalLabaBersihJ >= 0 ? 'text-amber-600' : 'text-red-600' }} font-bold">
                        Rp {{ number_format($totalLabaBersihJ, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-shadow">
            <h4 class="font-semibold text-gray-700 mb-3 pb-2 border-b">Umbulharjo</h4>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Pemasukan</span>
                    <span class="text-green-600 font-medium">Rp {{ number_format($totalPemasukanU, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Pengeluaran</span>
                    <span class="text-red-500 font-medium">Rp {{ number_format($totalPengeluaranU, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Laba</span>
                    <span class="text-blue-600 font-medium">Rp {{ number_format($totalLabaU, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Dana Darurat</span>
                    <span class="text-yellow-600 font-medium">Rp {{ number_format($danaDaruratU, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm border-t pt-2">
                    <span class="text-gray-700 font-semibold">Laba Bersih</span>
                    <span class="{{ $totalLabaBersihU >= 0 ? 'text-amber-600' : 'text-red-600' }} font-bold">
                        Rp {{ number_format($totalLabaBersihU, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         GRAFIK PERBANDINGAN
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-gray-200 mb-6 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-4 px-5 pt-5">
            <div>
                <h4 class="text-base font-semibold text-gray-800">Perbandingan Keuangan Cabang</h4>
                <p class="text-xs text-gray-500 mt-1">Pemasukan, pengeluaran, dan laba bersih</p>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-gray-600" aria-label="Legenda grafik">
                <span class="inline-flex items-center gap-2"><i class="w-2.5 h-2.5 rounded-full bg-green-600"></i>Pemasukan</span>
                <span class="inline-flex items-center gap-2"><i class="w-2.5 h-2.5 rounded-full bg-red-600"></i>Pengeluaran</span>
                <span class="inline-flex items-center gap-2"><i class="w-2.5 h-2.5 rounded-full bg-amber-600"></i>Laba bersih</span>
            </div>
        </div>
        <div id="chart-gabungan" wire:ignore class="px-2 pb-3" role="img" aria-label="Grafik perbandingan pemasukan, pengeluaran, dan laba bersih Jatiwaringin dan Umbulharjo"></div>
    </div>

    {{-- ══════════════════════════════════════════════════
         BREAKDOWN KATEGORI SEMUA CABANG
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-5 py-3 border-b bg-gray-50">
            <h3 class="font-semibold text-gray-700 text-sm">Breakdown Pengeluaran Per Kategori (Semua Cabang)</h3>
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
                    @foreach($breakdownKategoriAll as $kategori => $total)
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
                                @if($grandPengeluaran > 0)
                                    {{ number_format(($total / $grandPengeluaran) * 100, 1) }}%
                                @else
                                    0%
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr class="bg-gray-50 font-semibold">
                        <td class="px-4 py-3 text-xs uppercase text-gray-600">Total</td>
                        <td class="px-4 py-3 text-right text-red-600">Rp {{ number_format($grandPengeluaran, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right text-gray-500">100%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         BREAKDOWN KATEGORI PER CABANG
    ══════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        @foreach($breakdownKategoriPerCabang as $cabang => $breakdown)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-3 border-b bg-gray-50">
                    <h4 class="font-semibold text-gray-700 text-sm">{{ ucfirst($cabang) }}</h4>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3 text-left">Kategori</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($breakdown as $kategori => $total)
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
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>

    {{-- ══════════════════════════════════════════════════
         TABEL DETAIL JATIWARINGIN + PAGINATION
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-4">
        <div class="px-5 py-3 bg-gray-50 border-b">
            <h4 class="font-semibold text-gray-700 text-sm">Detail Jatiwaringin</h4>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Pemasukan</th>
                    <th class="px-4 py-3 text-right">Pengeluaran</th>
                    <th class="px-4 py-3 text-right">Dana Darurat</th>
                    <th class="px-4 py-3 text-right">Laba Bersih</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($paginatedJ as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $row['tanggal'] }}</td>
                        <td class="px-4 py-3 text-right text-green-600">Rp {{ number_format($row['pemasukan'], 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right text-red-500">Rp {{ number_format($row['pengeluaran'], 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right text-yellow-600">Rp {{ number_format($row['dana_darurat'], 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-bold {{ $row['laba_bersih'] >= 0 ? 'text-amber-600' : 'text-red-600' }}">
                            Rp {{ number_format($row['laba_bersih'], 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($paginatedJ->hasPages())
            <div class="px-4 py-3 border-t bg-gray-50">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>Menampilkan {{ $paginatedJ->firstItem() }}–{{ $paginatedJ->lastItem() }} dari {{ $paginatedJ->total() }} hari</span>
                    <div class="flex gap-1">
                        <button wire:click="$set('pageJ', {{ $paginatedJ->currentPage() - 1 }})"
                            @disabled($paginatedJ->onFirstPage())
                            class="px-2 py-1 rounded border text-xs {{ $paginatedJ->onFirstPage() ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-gray-100' }}">
                            ‹ Prev
                        </button>
                        @foreach(range(1, $paginatedJ->lastPage()) as $p)
                            <button wire:click="$set('pageJ', {{ $p }})"
                                class="px-2 py-1 rounded border text-xs {{ $paginatedJ->currentPage() === $p ? 'bg-red-500 text-white border-red-500' : 'hover:bg-gray-100' }}">
                                {{ $p }}
                            </button>
                        @endforeach
                        <button wire:click="$set('pageJ', {{ $paginatedJ->currentPage() + 1 }})"
                            @disabled($paginatedJ->onLastPage())
                            class="px-2 py-1 rounded border text-xs {{ $paginatedJ->onLastPage() ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-gray-100' }}">
                            Next ›
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════
         TABEL DETAIL UMBULHARJO + PAGINATION
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 bg-gray-50 border-b">
            <h4 class="font-semibold text-gray-700 text-sm">Detail Umbulharjo</h4>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Pemasukan</th>
                    <th class="px-4 py-3 text-right">Pengeluaran</th>
                    <th class="px-4 py-3 text-right">Dana Darurat</th>
                    <th class="px-4 py-3 text-right">Laba Bersih</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($paginatedU as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $row['tanggal'] }}</td>
                        <td class="px-4 py-3 text-right text-green-600">Rp {{ number_format($row['pemasukan'], 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right text-red-500">Rp {{ number_format($row['pengeluaran'], 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right text-yellow-600">Rp {{ number_format($row['dana_darurat'], 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-bold {{ $row['laba_bersih'] >= 0 ? 'text-amber-600' : 'text-red-600' }}">
                            Rp {{ number_format($row['laba_bersih'], 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($paginatedU->hasPages())
            <div class="px-4 py-3 border-t bg-gray-50">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>Menampilkan {{ $paginatedU->firstItem() }}–{{ $paginatedU->lastItem() }} dari {{ $paginatedU->total() }} hari</span>
                    <div class="flex gap-1">
                        <button wire:click="$set('pageU', {{ $paginatedU->currentPage() - 1 }})"
                            @disabled($paginatedU->onFirstPage())
                            class="px-2 py-1 rounded border text-xs {{ $paginatedU->onFirstPage() ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-gray-100' }}">
                            ‹ Prev
                        </button>
                        @foreach(range(1, $paginatedU->lastPage()) as $p)
                            <button wire:click="$set('pageU', {{ $p }})"
                                class="px-2 py-1 rounded border text-xs {{ $paginatedU->currentPage() === $p ? 'bg-red-500 text-white border-red-500' : 'hover:bg-gray-100' }}">
                                {{ $p }}
                            </button>
                        @endforeach
                        <button wire:click="$set('pageU', {{ $paginatedU->currentPage() + 1 }})"
                            @disabled($paginatedU->onLastPage())
                            class="px-2 py-1 rounded border text-xs {{ $paginatedU->onLastPage() ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-gray-100' }}">
                            Next ›
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@script
<script>
    let chartGabungan = null;
    const formatRupiah = value => new Intl.NumberFormat('id-ID', {
        style: 'currency', currency: 'IDR', maximumFractionDigits: 0,
    }).format(value);
    const formatRupiahRingkas = value => {
        const amount = Math.abs(value);
        const sign = value < 0 ? '-' : '';
        if (amount >= 1e9) return `Rp ${sign}${(amount / 1e9).toLocaleString('id-ID', { maximumFractionDigits: 1 })} M`;
        if (amount >= 1e6) return `Rp ${sign}${(amount / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt`;
        if (amount >= 1e3) return `Rp ${sign}${(amount / 1e3).toLocaleString('id-ID', { maximumFractionDigits: 0 })} rb`;
        return `Rp ${sign}${amount.toLocaleString('id-ID', { maximumFractionDigits: 0 })}`;
    };

    function chartSeries(data) {
        return [
            { name: 'Pemasukan', type: 'area', data: [data.jatiwaringin.pemasukan, data.umbulharjo.pemasukan] },
            { name: 'Pengeluaran', type: 'line', data: [data.jatiwaringin.pengeluaran, data.umbulharjo.pengeluaran] },
            { name: 'Laba Bersih', type: 'line', data: [data.jatiwaringin.laba, data.umbulharjo.laba] },
        ];
    }

    function renderChartGabungan(data) {
        const el = document.getElementById('chart-gabungan');
        if (!el) return;

        const series = chartSeries(data);
        if (chartGabungan) {
            chartGabungan.updateSeries(series, true);
            return;
        }

        const options = {
            chart: { type: 'line', height: 320, toolbar: { show: false }, fontFamily: 'inherit', animations: { speed: 350 } },
            series,
            colors: ['#16a34a', '#dc2626', '#d97706'],
            stroke: { curve: 'straight', width: [0, 2.5, 2.5], dashArray: [0, 5, 0] },
            fill: { type: 'solid', opacity: [0.14, 1, 1] },
            markers: { size: [0, 5, 5], strokeWidth: 2, hover: { size: 7 } },
            dataLabels: { enabled: false },
            xaxis: {
                categories: ['Jatiwaringin', 'Umbulharjo'],
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: { style: { colors: '#6b7280', fontSize: '12px' } },
            },
            yaxis: {
                forceNiceScale: true,
                labels: { formatter: formatRupiahRingkas, style: { colors: '#9ca3af', fontSize: '11px' } },
            },
            tooltip: { shared: true, intersect: false, y: { formatter: formatRupiah } },
            legend: { show: false },
            grid: { borderColor: '#e5e7eb', strokeDashArray: 4, padding: { left: 12, right: 16 } },
            noData: { text: 'Belum ada data untuk periode ini' },
        };

        chartGabungan = new ApexCharts(el, options);
        chartGabungan.render();
    }

    $wire.on('updateChartGabungan', ({ data }) => { renderChartGabungan(data); });

    renderChartGabungan(@js($chartData));
</script>
@endscript
