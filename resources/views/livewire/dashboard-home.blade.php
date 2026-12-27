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
         TREN 7 HARI TERAKHIR
    ══════════════════════════════════════════════════ --}}
    @php
        $rp = function ($n) {
            $a = abs((float) $n);
            $sign = $n < 0 ? '-' : '';
            if ($a >= 1e9) return 'Rp ' . $sign . number_format($a / 1e9, 1, ',', '.') . ' M';
            if ($a >= 1e6) return 'Rp ' . $sign . number_format($a / 1e6, 1, ',', '.') . ' jt';
            if ($a >= 1e3) return 'Rp ' . $sign . number_format($a / 1e3, 0, ',', '.') . ' rb';
            return 'Rp ' . $sign . number_format($a, 0, ',', '.');
        };
        $niceMax = function ($max) {
            if ($max <= 0) return 1;
            $p = 10 ** floor(log10($max));
            foreach ([1, 1.2, 1.6, 2, 2.4, 3, 4, 5, 6, 8, 10] as $m) {
                if ($m * $p >= $max) return $m * $p;
            }
            return 10 * $p;
        };
        $rows = 10;
        $labels = array_column($chartData, 'tanggal');
        $series = [
            ['key' => 'pemasukan', 'label' => 'Pemasukan', 'accent' => '#16a34a', 'higher' => true, 'values' => array_map(fn ($v) => (float) $v, array_column($chartData, 'pemasukan'))],
            ['key' => 'pengeluaran', 'label' => 'Pengeluaran', 'accent' => '#dc2626', 'higher' => false, 'values' => array_map(fn ($v) => (float) $v, array_column($chartData, 'pengeluaran'))],
            ['key' => 'laba', 'label' => 'Laba', 'accent' => '#d97706', 'higher' => true, 'values' => array_map(fn ($v) => (float) $v, array_column($chartData, 'laba'))],
        ];
        $trend = collect($series)->map(function ($s) use ($rp, $niceMax, $rows, $labels) {
            $vals = $s['values'];
            $top = $niceMax(max(0, max($vals)));
            $last = $vals ? end($vals) : 0;
            $prev = array_slice($vals, 0, -1);
            $avg = count($prev) ? array_sum($prev) / count($prev) : 0;
            $delta = $avg > 0 ? (($last - $avg) / $avg) * 100 : ($last > 0 ? 100 : 0);
            $tone = abs($delta) < 0.05 ? 'flat' : (($delta > 0) === $s['higher'] ? 'good' : 'bad');
            $s['accent'] = $s['key'] === 'laba' && $last < 0 ? '#dc2626' : $s['accent'];
            return [
                'key' => $s['key'],
                'label' => $s['label'],
                'accent' => $s['accent'],
                'levels' => array_map(fn ($v) => $v <= 0 ? 0 : min($rows, max(1, (int) round($v / $top * $rows))), $vals),
                'valuesFmt' => array_map($rp, $vals),
                'yTicks' => collect([1, 0.75, 0.5, 0.25])->map(fn ($f) => ['at' => (1 - $f) * 100, 'label' => $rp($top * $f)])->all(),
                'summary' => $rp(array_sum($vals)),
                'delta' => ($delta > 0 ? '+' : ($delta < 0 ? '-' : '')) . number_format(abs($delta), 1, ',', '.') . '%',
                'tone' => $tone,
                'aria' => $s['label'] . ': ' . collect($labels)->map(fn ($l, $i) => $l . ' ' . $rp($vals[$i]))->implode(', '),
            ];
        })->values()->all();
    @endphp
    <div class="cct-root" data-aos="fade-up"
        x-data="{
            k: 0,
            active: -1,
            rows: {{ $rows }},
            metrics: @js($trend),
            labels: @js($labels),
            icons: ['M4 18l5-6 4 3 7-9', 'M4 6l5 6 4-3 7 9', 'M4 7h16M4 12h10M4 17h6'],
            m() { return this.metrics[this.k] },
            n() { return this.m().levels.length },
            pct() { return ((Math.max(this.active, 0) + 0.5) / this.n()) * 100 },
            tipTop() { return Math.min(88, Math.max(12, (1 - (this.active >= 0 ? this.m().levels[this.active] : 0) / this.rows) * 100)) },
            pick(i) { this.k = i; this.active = -1 },
            stepPlot(e) {
                if (e.key === 'Escape') { this.active = -1; return }
                if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return
                e.preventDefault()
                const s = e.key === 'ArrowRight' ? 1 : -1
                this.active = Math.min(this.n() - 1, Math.max(0, this.active < 0 ? (s > 0 ? 0 : this.n() - 1) : this.active + s))
            },
            stepTabs(e) {
                if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return
                e.preventDefault()
                this.pick((this.k + (e.key === 'ArrowRight' ? 1 : this.metrics.length - 1)) % this.metrics.length)
            }
        }"
        :class="active >= 0 ? 'cct-hot' : ''"
        :style="{ '--cct-accent': m().accent }">

        <div class="cct-head">
            <div>
                <div class="cct-title">Tren Keuangan 7 Hari Terakhir</div>
                <div class="cct-cap">Harian · transaksi dua cabang</div>
            </div>
            <span class="cct-badge" x-text="m().label"></span>
        </div>

        <div class="cct-chart">
            <div class="cct-y" aria-hidden="true">
                <template x-for="t in m().yTicks" :key="t.at">
                    <span :style="{ top: t.at + '%' }" x-text="t.label"></span>
                </template>
            </div>

            <div class="cct-plot" tabindex="0" role="img" :aria-label="m().aria"
                @keydown="stepPlot($event)" @pointerleave="active = -1" @blur="active = -1">
                <span class="cct-grid" style="top: 75%" aria-hidden="true"></span>
                <span class="cct-grid" style="top: 50%" aria-hidden="true"></span>
                <span class="cct-grid" style="top: 25%" aria-hidden="true"></span>
                <span class="cct-grid" style="top: 0%" aria-hidden="true"></span>

                <template x-for="(level, c) in m().levels" :key="m().key + c">
                    <div class="cct-col" :class="c === active ? 'cct-act' : ''"
                        @pointerenter="active = c" @pointerdown="active = c">
                        <template x-for="r in rows" :key="r">
                            <span class="cct-cell"
                                :class="{ 'cct-on': r <= level, 'cct-cap1': r === level && level < rows }"
                                :style="{ '--c': c, '--r': r - 1 }"></span>
                        </template>
                    </div>
                </template>

                <span class="cct-line" :style="{ left: pct() + '%' }" aria-hidden="true"></span>
                <div class="cct-tip" :class="pct() > 66 ? 'cct-flipx' : ''"
                    :style="{ left: pct() + '%', top: 'clamp(26px, ' + tipTop() + '%, calc(100% - 26px))' }" aria-live="polite">
                    <div class="cct-tip-d" x-text="active >= 0 ? labels[active] : ''"></div>
                    <div class="cct-tip-v"><i aria-hidden="true"></i><span x-text="active >= 0 ? m().valuesFmt[active] : ''"></span></div>
                </div>
            </div>

            <div class="cct-x" aria-hidden="true">
                <template x-for="(l, i) in labels" :key="l">
                    <span :style="{ left: ((i + 0.5) / labels.length * 100) + '%' }" x-text="l"></span>
                </template>
                <span class="cct-pin" :style="{ left: pct() + '%' }" x-text="active >= 0 ? labels[active] : ''"></span>
            </div>
        </div>

        <div class="cct-tabs" role="tablist" aria-label="Pilih metrik" @keydown="stepTabs($event)"
            :style="{ '--n': metrics.length, '--k': k }">
            <span class="cct-ind" aria-hidden="true"></span>
            <template x-for="(x, i) in metrics" :key="x.key">
                <button type="button" role="tab" class="cct-tab"
                    :aria-selected="i === k" :tabindex="i === k ? 0 : -1" @click="pick(i)">
                    <span class="cct-tl">
                        <span class="cct-ic">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path :d="icons[i % icons.length]" />
                            </svg>
                        </span>
                        <span x-text="x.label"></span>
                    </span>
                    <span class="cct-tv" x-text="x.summary"></span>
                    <span class="cct-td">
                        <span :class="x.tone === 'good' ? 'cct-good' : x.tone === 'bad' ? 'cct-bad' : ''" x-text="x.delta"></span>
                        vs rata-rata 6 hari
                    </span>
                </button>
            </template>
        </div>
    </div>
</div>
