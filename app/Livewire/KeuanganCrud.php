<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Livewire\WithPagination;

class KeuanganCrud extends Component
{
    use WithPagination;

    public string $cabang = '';
    public int $filterBulan;
    public int $filterTahun;

    // ── Search / Filter ────────────────────────────────────────────
    public string $searchPemasukan    = '';
    public string $searchPengeluaran  = '';
    public string $filterKategori     = '';

    // Summary
    public float $totalPemasukan   = 0;
    public float $totalPengeluaran = 0;
    public float $totalDanaDarurat = 0;
    public float $totalLabaBersih  = 0;

    // Modal Pemasukan
    public bool $showModalPemasukan  = false;
    public bool $isEditPemasukan     = false;
    public ?int $editPemasukanId     = null;
    public string $tanggalPemasukan  = '';
    public string $nominalPemasukan  = '';
    public string $memoPemasukan     = '';

    // Modal Pengeluaran
    public bool $showModalPengeluaran    = false;
    public bool $isEditPengeluaran       = false;
    public ?int $editPengeluaranId       = null;
    public string $tanggalPengeluaran    = '';
    public string $kategoriPengeluaran   = '';
    public string $nominalPengeluaran    = '';
    public string $keteranganPengeluaran = '';

    public function mount(string $cabang): void
    {
        $this->cabang      = $cabang;
        $this->filterBulan = (int) now()->format('m');
        $this->filterTahun = (int) now()->format('Y');
        $this->recalcSummary();
    }

    // ── Computed: list data ────────────────────────────────────────

    public function getPemasukanListProperty()
    {
        return Pemasukan::where('cabang', $this->cabang)
            ->whereMonth('tanggal', $this->filterBulan)
            ->whereYear('tanggal', $this->filterTahun)
            ->when($this->searchPemasukan, function ($q) {
                $q->where('memo', 'like', '%' . $this->searchPemasukan . '%');
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(15, ['*'], 'pemasukanPage');
    }

    public function getPengeluaranListProperty()
    {
        return Pengeluaran::where('cabang', $this->cabang)
            ->whereMonth('tanggal', $this->filterBulan)
            ->whereYear('tanggal', $this->filterTahun)
            ->when($this->searchPengeluaran, function ($q) {
                $q->where('keterangan', 'like', '%' . $this->searchPengeluaran . '%');
            })
            ->when($this->filterKategori, function ($q) {
                $q->where('kategori', $this->filterKategori);
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(15, ['*'], 'pengeluaranPage');
    }

    // ── Summary ────────────────────────────────────────────────────

    public function recalcSummary(): void
    {
        $this->totalPemasukan = (float) Pemasukan::where('cabang', $this->cabang)
            ->whereMonth('tanggal', $this->filterBulan)
            ->whereYear('tanggal', $this->filterTahun)
            ->sum('nominal');

        $this->totalPengeluaran = (float) Pengeluaran::where('cabang', $this->cabang)
            ->whereMonth('tanggal', $this->filterBulan)
            ->whereYear('tanggal', $this->filterTahun)
            ->sum('nominal');

        $this->totalDanaDarurat = (float) Pengeluaran::where('cabang', $this->cabang)
            ->where('kategori', 'Dana Darurat')
            ->whereMonth('tanggal', $this->filterBulan)
            ->whereYear('tanggal', $this->filterTahun)
            ->sum('nominal');

        $laba = $this->totalPemasukan - $this->totalPengeluaran;
        $this->totalLabaBersih = $laba - $this->totalDanaDarurat;
    }

    public function updatedFilterBulan(): void
    {
        $this->resetPage('pemasukanPage');
        $this->resetPage('pengeluaranPage');
        $this->recalcSummary();
    }

    public function updatedFilterTahun(): void
    {
        $this->resetPage('pemasukanPage');
        $this->resetPage('pengeluaranPage');
        $this->recalcSummary();
    }

    // ── Search watchers ────────────────────────────────────────────

    public function updatedSearchPemasukan(): void
    {
        $this->resetPage('pemasukanPage');
    }

    public function updatedSearchPengeluaran(): void
    {
        $this->resetPage('pengeluaranPage');
    }

    public function updatedFilterKategori(): void
    {
        $this->resetPage('pengeluaranPage');
    }

    public function clearFilterPemasukan(): void
    {
        $this->searchPemasukan = '';
        $this->resetPage('pemasukanPage');
    }

    public function clearFilterPengeluaran(): void
    {
        $this->searchPengeluaran = '';
        $this->filterKategori    = '';
        $this->resetPage('pengeluaranPage');
    }

    // ── Pemasukan CRUD ─────────────────────────────────────────────

    public function openModalPemasukan(): void
    {
        $this->resetPemasukanForm();
        $this->isEditPemasukan    = false;
        $this->showModalPemasukan = true;
    }

    public function editPemasukan(int $id): void
    {
        $record = Pemasukan::findOrFail($id);
        $this->editPemasukanId    = $record->id;
        $this->tanggalPemasukan   = $record->tanggal->format('Y-m-d');
        $this->nominalPemasukan   = (string) $record->nominal;
        $this->memoPemasukan      = $record->memo ?? '';
        $this->isEditPemasukan    = true;
        $this->showModalPemasukan = true;
    }

    public function simpanPemasukan(): void
    {
        $this->validate([
            'tanggalPemasukan' => 'required|date',
            'nominalPemasukan' => 'required|numeric|min:0',
            'memoPemasukan'    => 'nullable|string|max:500',
        ]);

        $data = [
            'cabang'  => $this->cabang,
            'tanggal' => $this->tanggalPemasukan,
            'nominal' => $this->nominalPemasukan,
            'memo'    => $this->memoPemasukan ?: null,
        ];

        $isEdit = $this->isEditPemasukan;

        if ($isEdit) {
            Pemasukan::findOrFail($this->editPemasukanId)->update($data);
        } else {
            Pemasukan::create($data);
            $this->resetPage('pemasukanPage');
        }

        $this->showModalPemasukan = false;
        $this->resetPemasukanForm();
        $this->recalcSummary();
        $this->dispatch('toast-success', message: $isEdit ? 'Pemasukan berhasil diupdate!' : 'Pemasukan berhasil ditambah!');
    }

    public function deletePemasukan(int $id): void
    {
        Pemasukan::findOrFail($id)->delete();
        $this->resetPage('pemasukanPage');
        $this->recalcSummary();
        $this->dispatch('toast-success', message: 'Pemasukan berhasil dihapus!');
    }

    private function resetPemasukanForm(): void
    {
        $this->editPemasukanId  = null;
        $this->tanggalPemasukan = now()->format('Y-m-d');
        $this->nominalPemasukan = '';
        $this->memoPemasukan    = '';
    }

    // ── Pengeluaran CRUD ───────────────────────────────────────────

    public function openModalPengeluaran(): void
    {
        $this->resetPengeluaranForm();
        $this->isEditPengeluaran    = false;
        $this->showModalPengeluaran = true;
    }

    public function editPengeluaran(int $id): void
    {
        $record = Pengeluaran::findOrFail($id);
        $this->editPengeluaranId     = $record->id;
        $this->tanggalPengeluaran    = $record->tanggal->format('Y-m-d');
        $this->kategoriPengeluaran   = $record->kategori;
        $this->nominalPengeluaran    = (string) $record->nominal;
        $this->keteranganPengeluaran = $record->keterangan ?? '';
        $this->isEditPengeluaran     = true;
        $this->showModalPengeluaran  = true;
    }

    public function simpanPengeluaran(): void
    {
        $this->validate([
            'tanggalPengeluaran'    => 'required|date',
            'kategoriPengeluaran'   => 'required|in:' . implode(',', Pengeluaran::KATEGORI),
            'nominalPengeluaran'    => 'required|numeric|min:0',
            'keteranganPengeluaran' => 'nullable|string|max:500',
        ]);

        $data = [
            'cabang'     => $this->cabang,
            'tanggal'    => $this->tanggalPengeluaran,
            'kategori'   => $this->kategoriPengeluaran,
            'nominal'    => $this->nominalPengeluaran,
            'keterangan' => $this->keteranganPengeluaran ?: null,
        ];

        $isEdit = $this->isEditPengeluaran;

        if ($isEdit) {
            Pengeluaran::findOrFail($this->editPengeluaranId)->update($data);
        } else {
            Pengeluaran::create($data);
            $this->resetPage('pengeluaranPage');
        }

        $this->showModalPengeluaran = false;
        $this->resetPengeluaranForm();
        $this->recalcSummary();
        $this->dispatch('toast-success', message: $isEdit ? 'Pengeluaran berhasil diupdate!' : 'Pengeluaran berhasil ditambah!');
    }

    public function deletePengeluaran(int $id): void
    {
        Pengeluaran::findOrFail($id)->delete();
        $this->resetPage('pengeluaranPage');
        $this->recalcSummary();
        $this->dispatch('toast-success', message: 'Pengeluaran berhasil dihapus!');
    }

    private function resetPengeluaranForm(): void
    {
        $this->editPengeluaranId     = null;
        $this->tanggalPengeluaran    = now()->format('Y-m-d');
        $this->kategoriPengeluaran   = '';
        $this->nominalPengeluaran    = '';
        $this->keteranganPengeluaran = '';
    }

    public function render()
    {
        return view('livewire.keuangan-crud', [
            'pemasukanList'   => $this->pemasukanList,
            'pengeluaranList' => $this->pengeluaranList,
        ]);
    }
}