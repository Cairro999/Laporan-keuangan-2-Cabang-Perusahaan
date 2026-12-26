<div>
    {{-- ══════════════════════════════════════════════════
         SUMMARY CARDS
    ══════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Total Pemasukan</p>
            <p class="text-2xl font-bold text-green-600 mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Total Pengeluaran</p>
            <p class="text-2xl font-bold text-red-500 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
            <p class="text-sm text-gray-500">Laba Bersih</p>
            <p class="text-2xl font-bold {{ $totalLabaBersih >= 0 ? 'text-amber-600' : 'text-red-600' }} mt-1">
                Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}
            </p>
            @if($totalDanaDarurat > 0)
                <p class="text-xs text-gray-400 mt-1">Dana Darurat: Rp {{ number_format($totalDanaDarurat, 0, ',', '.') }}</p>
            @endif
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         HEADER: FILTER BULAN/TAHUN + TOMBOL TAMBAH
    ══════════════════════════════════════════════════ --}}
    <div class="flex items-center justify-between mb-4">
        <div class="flex gap-3">
            <select wire:model.live="filterBulan"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                @foreach(range(1, 12) as $bln)
                    <option value="{{ $bln }}">{{ Carbon\Carbon::create()->month($bln)->translatedFormat('F') }}</option>
                @endforeach
            </select>
            <select wire:model.live="filterTahun"
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                @foreach(range(date('Y') - 2, date('Y')) as $tahun)
                    <option value="{{ $tahun }}">{{ $tahun }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button wire:click="openModalPemasukan"
                class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                + Pemasukan
            </button>
            <button wire:click="openModalPengeluaran"
                class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                + Pengeluaran
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════
         TABEL PEMASUKAN
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="px-4 py-3 bg-gray-50 border-b">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <h4 class="font-semibold text-gray-700 text-sm">Pemasukan</h4>
                    <span class="text-xs text-green-600 font-medium">{{ $pemasukanList->total() }} transaksi</span>
                </div>
                {{-- Search memo pemasukan --}}
                <div class="flex items-center gap-2">
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input
                            wire:model.live.debounce.300ms="searchPemasukan"
                            type="text"
                            placeholder="Cari memo..."
                            class="w-48 rounded-lg border border-gray-200 bg-white py-1.5 pl-8 pr-3 text-xs text-gray-700 placeholder-gray-400
                                   focus:border-green-400 focus:outline-none focus:ring-2 focus:ring-green-400/20
                                   transition-all duration-150"
                        />
                    </div>
                    @if($searchPemasukan)
                        <button
                            wire:click="clearFilterPemasukan"
                            class="flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs text-gray-500
                                   hover:border-gray-300 hover:text-gray-700 transition-all duration-150"
                            title="Reset pencarian"
                        >
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                            </svg>
                            Reset
                        </button>
                    @endif
                </div>
            </div>
            {{-- Active search indicator --}}
            @if($searchPemasukan)
                <div class="mt-2 flex items-center gap-1.5">
                    <span class="text-xs text-gray-400">Menampilkan hasil untuk:</span>
                    <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                        "{{ $searchPemasukan }}"
                    </span>
                </div>
            @endif
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3">Memo</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pemasukanList as $item)
                    <tr wire:key="pemasukan-{{ $item->id }}" class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right text-green-600 font-medium">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $item->memo ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <button wire:click="editPemasukan({{ $item->id }})" wire:key="edit-p-{{ $item->id }}"
                                    class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                    Edit
                                </button>
                                <button wire:click="deletePemasukan({{ $item->id }})" wire:key="del-p-{{ $item->id }}"
                                    wire:confirm="Yakin hapus data pemasukan ini?"
                                    class="text-red-600 hover:text-red-800 text-xs font-medium">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                            @if($searchPemasukan)
                                Tidak ada memo yang mengandung "{{ $searchPemasukan }}"
                            @else
                                Belum ada data pemasukan
                            @endif
                        </td>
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
         TABEL PENGELUARAN
    ══════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 py-3 bg-gray-50 border-b">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 shrink-0">
                    <h4 class="font-semibold text-gray-700 text-sm">Pengeluaran</h4>
                    <span class="text-xs text-red-500 font-medium">{{ $pengeluaranList->total() }} transaksi</span>
                </div>
                {{-- Filter kategori + search keterangan --}}
                <div class="flex items-center gap-2">
                    {{-- Dropdown kategori --}}
                    <select
                        wire:model.live="filterKategori"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-700
                               focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-400/20
                               transition-all duration-150"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\Pengeluaran::KATEGORI as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                    {{-- Search keterangan --}}
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input
                            wire:model.live.debounce.300ms="searchPengeluaran"
                            type="text"
                            placeholder="Cari keterangan..."
                            class="w-48 rounded-lg border border-gray-200 bg-white py-1.5 pl-8 pr-3 text-xs text-gray-700 placeholder-gray-400
                                   focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-400/20
                                   transition-all duration-150"
                        />
                    </div>
                    @if($searchPengeluaran || $filterKategori)
                        <button
                            wire:click="clearFilterPengeluaran"
                            class="flex items-center gap-1 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs text-gray-500
                                   hover:border-gray-300 hover:text-gray-700 transition-all duration-150"
                            title="Reset semua filter"
                        >
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                            </svg>
                            Reset
                        </button>
                    @endif
                </div>
            </div>
            {{-- Active filter indicators --}}
            @if($searchPengeluaran || $filterKategori)
                <div class="mt-2 flex items-center gap-1.5 flex-wrap">
                    <span class="text-xs text-gray-400">Filter aktif:</span>
                    @if($filterKategori)
                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                            {{ $filterKategori }}
                        </span>
                    @endif
                    @if($searchPengeluaran)
                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                            "{{ $searchPengeluaran }}"
                        </span>
                    @endif
                </div>
            @endif
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3">Keterangan</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pengeluaranList as $item)
                    <tr wire:key="pengeluaran-{{ $item->id }}" class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs
                                {{ $item->kategori === 'Dana Darurat' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $item->kategori }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-red-500 font-medium">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $item->keterangan ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <button wire:click="editPengeluaran({{ $item->id }})" wire:key="edit-e-{{ $item->id }}"
                                    class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                    Edit
                                </button>
                                <button wire:click="deletePengeluaran({{ $item->id }})" wire:key="del-e-{{ $item->id }}"
                                    wire:confirm="Yakin hapus data pengeluaran ini?"
                                    class="text-red-600 hover:text-red-800 text-xs font-medium">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                            @if($searchPengeluaran || $filterKategori)
                                Tidak ada data yang cocok dengan filter yang dipilih
                            @else
                                Belum ada data pengeluaran
                            @endif
                        </td>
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

    {{-- ══════════════════════════════════════════════════
         MODAL PEMASUKAN
    ══════════════════════════════════════════════════ --}}
    @if($showModalPemasukan)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">
                {{ $isEditPemasukan ? 'Edit Pemasukan' : 'Catat Pemasukan' }}
            </h4>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input wire:model="tanggalPemasukan" type="date"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @error('tanggalPemasukan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                    <input wire:model="nominalPemasukan" type="number" min="0"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @error('nominalPemasukan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Memo</label>
                    <textarea wire:model="memoPemasukan" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400"
                        placeholder="Catatan tambahan..."></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button wire:click="$set('showModalPemasukan', false)"
                    class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Batal</button>
                <button wire:click="simpanPemasukan"
                    class="px-4 py-2 text-sm bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                    {{ $isEditPemasukan ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- ══════════════════════════════════════════════════
         MODAL PENGELUARAN
    ══════════════════════════════════════════════════ --}}
    @if($showModalPengeluaran)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">
                {{ $isEditPengeluaran ? 'Edit Pengeluaran' : 'Catat Pengeluaran' }}
            </h4>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input wire:model="tanggalPengeluaran" type="date"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @error('tanggalPengeluaran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select wire:model="kategoriPengeluaran"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach(\App\Models\Pengeluaran::KATEGORI as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategoriPengeluaran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                    <input wire:model="nominalPengeluaran" type="number" min="0"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                    @error('nominalPengeluaran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea wire:model="keteranganPengeluaran" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400"
                        placeholder="Catatan tambahan..."></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button wire:click="$set('showModalPengeluaran', false)"
                    class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Batal</button>
                <button wire:click="simpanPengeluaran"
                    class="px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium">
                    {{ $isEditPengeluaran ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </div>
    </div>
    @endif
</div>