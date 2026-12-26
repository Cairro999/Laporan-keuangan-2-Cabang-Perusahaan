<div>
    {{-- SVG Icon Helpers (inline, reusable via x-blade atau langsung) --}}

    {{-- Filter & Tombol --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex gap-3">
            <select wire:model.live="filterBulan"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                @foreach(range(1, 12) as $bulan)
                    <option value="{{ $bulan }}">{{ \Carbon\Carbon::createFromDate(2000, $bulan, 1)->translatedFormat('F') }}</option>
                @endforeach
            </select>
            <select wire:model.live="filterTahun"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 overflow-y-auto">
                @foreach(range(2020, 2099) as $tahun)
                    <option value="{{ $tahun }}">{{ $tahun }}</option>
                @endforeach
            </select>
        </div>
        <button wire:click="openModal"
            class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            {{-- icon: plus --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Set Target Omzet
        </button>
    </div>

    {{-- Progress Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        {{-- Jatiwaringin --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    {{-- icon: map pin --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    <h4 class="font-semibold text-gray-700">Jatiwaringin</h4>
                </div>
                <span class="text-2xl font-bold {{ $progressJ >= 100 ? 'text-green-600' : ($progressJ >= 80 ? 'text-amber-500' : 'text-red-500') }}">
                    {{ $progressJ }}%
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3 mb-4">
                <div class="h-3 rounded-full transition-all duration-500
                    {{ $progressJ >= 100 ? 'bg-green-500' : ($progressJ >= 80 ? 'bg-amber-500' : 'bg-red-500') }}"
                    style="width: {{ $progressJ }}%"></div>
            </div>
            <div class="flex justify-between text-sm">
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Pemasukan</p>
                    <p class="font-semibold text-green-600">Rp {{ number_format($pemasukanJ, 0, ',', '.') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-400 text-xs mb-0.5">Target</p>
                    <p class="font-semibold text-gray-700">Rp {{ number_format($targetJ, 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="mt-3">
                @if($progressJ >= 100)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium">
                        {{-- icon: check circle --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Target Tercapai!
                    </span>
                @elseif($progressJ >= 80)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full font-medium">
                        {{-- icon: exclamation triangle --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        Kurang Rp {{ number_format($targetJ - $pemasukanJ, 0, ',', '.') }} lagi
                    </span>
                @elseif($progressJ > 0)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-red-100 text-red-700 px-2.5 py-1 rounded-full font-medium">
                        {{-- icon: x circle --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Kurang Rp {{ number_format($targetJ - $pemasukanJ, 0, ',', '.') }} lagi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs bg-gray-100 text-gray-500 px-2.5 py-1 rounded-full font-medium">
                        {{-- icon: minus circle --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Belum ada pemasukan
                    </span>
                @endif
            </div>
        </div>

        {{-- Umbulharjo --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    <h4 class="font-semibold text-gray-700">Umbulharjo</h4>
                </div>
                <span class="text-2xl font-bold {{ $progressU >= 100 ? 'text-green-600' : ($progressU >= 80 ? 'text-amber-500' : 'text-red-500') }}">
                    {{ $progressU }}%
                </span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3 mb-4">
                <div class="h-3 rounded-full transition-all duration-500
                    {{ $progressU >= 100 ? 'bg-green-500' : ($progressU >= 80 ? 'bg-amber-500' : 'bg-red-500') }}"
                    style="width: {{ $progressU }}%"></div>
            </div>
            <div class="flex justify-between text-sm">
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Pemasukan</p>
                    <p class="font-semibold text-green-600">Rp {{ number_format($pemasukanU, 0, ',', '.') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-400 text-xs mb-0.5">Target</p>
                    <p class="font-semibold text-gray-700">Rp {{ number_format($targetU, 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="mt-3">
                @if($progressU >= 100)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Target Tercapai!
                    </span>
                @elseif($progressU >= 80)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        Kurang Rp {{ number_format($targetU - $pemasukanU, 0, ',', '.') }} lagi
                    </span>
                @elseif($progressU > 0)
                    <span class="inline-flex items-center gap-1.5 text-xs bg-red-100 text-red-700 px-2.5 py-1 rounded-full font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Kurang Rp {{ number_format($targetU - $pemasukanU, 0, ',', '.') }} lagi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs bg-gray-100 text-gray-500 px-2.5 py-1 rounded-full font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Belum ada pemasukan
                    </span>
                @endif
            </div>
        </div>

    </div>

    {{-- Tabel Riwayat 12 Bulan --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
            {{-- icon: table cells --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m2.25-2.25h.375a1.125 1.125 0 0 1 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125h-.375m-8.625-1.5h7.5" />
            </svg>
            <div>
                <h4 class="font-semibold text-gray-700">Riwayat Target Omzet</h4>
                <p class="text-xs text-gray-400 mt-0.5">Tahun {{ $filterTahun }} — 12 bulan</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                        <th class="px-5 py-3 text-left font-medium">Bulan</th>
                        <th class="px-5 py-3 text-right font-medium">Target J</th>
                        <th class="px-5 py-3 text-right font-medium">Pencapaian J</th>
                        <th class="px-5 py-3 text-center font-medium">Status J</th>
                        <th class="px-5 py-3 text-right font-medium">Target U</th>
                        <th class="px-5 py-3 text-right font-medium">Pencapaian U</th>
                        <th class="px-5 py-3 text-center font-medium">Status U</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($riwayat as $row)
                        <tr class="hover:bg-gray-50 transition-colors {{ $row['bulan'] == $filterBulan ? 'bg-red-50 hover:bg-red-50' : '' }}">
                            <td class="px-5 py-3 font-medium text-gray-700">
                                <div class="flex items-center gap-2">
                                    {{ $row['nama_bulan'] }}
                                    @if($row['bulan'] == $filterBulan)
                                        <span class="text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded-full font-normal">Dipilih</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Jatiwaringin --}}
                            <td class="px-5 py-3 text-right text-gray-600">
                                @if($row['targetJ'] > 0)
                                    Rp {{ number_format($row['targetJ'], 0, ',', '.') }}
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right text-gray-600">
                                @if($row['pemasukanJ'] > 0)
                                    Rp {{ number_format($row['pemasukanJ'], 0, ',', '.') }}
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center">
                                @if($row['statusJ'] === 'tercapai')
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                        {{ $row['persenJ'] }}%
                                    </span>
                                @elseif($row['statusJ'] === 'hampir')
                                    <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-xs font-medium px-2 py-1 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                        </svg>
                                        {{ $row['persenJ'] }}%
                                    </span>
                                @elseif($row['statusJ'] === 'belum')
                                    <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-medium px-2 py-1 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                        {{ $row['persenJ'] }}%
                                    </span>
                                @else
                                    <span class="text-gray-300 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Umbulharjo --}}
                            <td class="px-5 py-3 text-right text-gray-600">
                                @if($row['targetU'] > 0)
                                    Rp {{ number_format($row['targetU'], 0, ',', '.') }}
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right text-gray-600">
                                @if($row['pemasukanU'] > 0)
                                    Rp {{ number_format($row['pemasukanU'], 0, ',', '.') }}
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center">
                                @if($row['statusU'] === 'tercapai')
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                        {{ $row['persenU'] }}%
                                    </span>
                                @elseif($row['statusU'] === 'hampir')
                                    <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 text-xs font-medium px-2 py-1 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                        </svg>
                                        {{ $row['persenU'] }}%
                                    </span>
                                @elseif($row['statusU'] === 'belum')
                                    <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-medium px-2 py-1 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                        </svg>
                                        {{ $row['persenU'] }}%
                                    </span>
                                @else
                                    <span class="text-gray-300 text-xs">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Legenda --}}
        <div class="px-5 py-3 border-t border-gray-100 bg-gray-50 flex flex-wrap gap-4 text-xs text-gray-500">
            <span class="flex items-center gap-1.5">
                <span class="inline-flex items-center justify-center w-4 h-4 bg-green-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-green-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                </span>
                Tercapai (≥ 100%)
            </span>
            <span class="flex items-center gap-1.5">
                <span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </span>
                Hampir (≥ 80%)
            </span>
            <span class="flex items-center gap-1.5">
                <span class="inline-flex items-center justify-center w-4 h-4 bg-red-100 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-red-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </span>
                Belum tercapai (< 80%)
            </span>
        </div>
    </div>

    {{-- Modal Set Target --}}
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-1">
                <h4 class="text-lg font-semibold text-gray-800">Set Target Omzet</h4>
                <button wire:click="$set('showModal', false)" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <p class="text-sm text-gray-400 mb-4">
                {{ \Carbon\Carbon::createFromDate(2000, $filterBulan, 1)->translatedFormat('F') }} {{ $filterTahun }}
            </p>

            {{-- Notifikasi duplikat --}}
            @if($isTargetJSudahAda || $isTargetUSudahAda)
                <div class="mb-4 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
                    <div class="flex items-start gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-amber-700 mb-1">Target bulan ini sudah pernah diset:</p>
                            <ul class="space-y-0.5 text-xs text-amber-700">
                                @if($isTargetJSudahAda)
                                    <li>· Jatiwaringin: <span class="font-semibold">Rp {{ number_format($targetJ, 0, ',', '.') }}</span></li>
                                @endif
                                @if($isTargetUSudahAda)
                                    <li>· Umbulharjo: <span class="font-semibold">Rp {{ number_format($targetU, 0, ',', '.') }}</span></li>
                                @endif
                            </ul>
                            <p class="mt-1.5 text-xs text-amber-600">Simpan akan mengupdate target yang sudah ada.</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Target Jatiwaringin (Rp)</label>
                    <input wire:model="inputTargetJ" type="number"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @error('inputTargetJ') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Target Umbulharjo (Rp)</label>
                    <input wire:model="inputTargetU" type="number"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @error('inputTargetU') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button wire:click="$set('showModal', false)"
                    class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800 transition-colors">
                    Batal
                </button>
                <button wire:click="saveTarget"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                    </svg>
                    Simpan
                </button>
            </div>
        </div>
    </div>
    @endif
</div>