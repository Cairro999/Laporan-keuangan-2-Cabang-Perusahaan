<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class LaporanCabang extends Component
{
    use WithPagination;

    public string $cabang = '';
    public string $periode = 'bulanan';
    public string $filterTahun = '';
    public string $filterBulan = '';
    public string $filterTanggal = '';
    public string $filterMinggu = '';

    public float $totalPemasukan    = 0;
    public float $totalPengeluaran  = 0;
    public float $danaDarurat       = 0;
    public float $totalLaba         = 0;
    public float $totalLabaBersih   = 0;

    public array $chartData         = [];

    public function mount(string $cabang): void
    {
        $this->cabang        = $cabang;
        $this->filterTahun   = now()->format('Y');
        $this->filterBulan   = now()->format('m');
        $this->filterTanggal = now()->format('Y-m-d');
        $this->filterMinggu  = (string) now()->weekOfYear;
        $this->loadData();
    }

    public function loadData(): void
    {
        $qP = Pemasukan::where('cabang', $this->cabang);
        $qE = Pengeluaran::where('cabang', $this->cabang);

        $this->applyPeriodeFilter($qP);
        $this->applyPeriodeFilter($qE);

        $this->totalPemasukan   = (float) (clone $qP)->sum('nominal');
        $this->totalPengeluaran = (float) (clone $qE)->sum('nominal');
        $this->danaDarurat      = (float) (clone $qE)->where('kategori', 'Dana Darurat')->sum('nominal');
        $this->totalLaba        = $this->totalPemasukan - $this->totalPengeluaran;
        $this->totalLabaBersih  = $this->totalLaba - $this->danaDarurat;

        // Chart: gabungkan pemasukan & pengeluaran per tanggal
        $pemasukan   = (clone $qP)->orderBy('tanggal')->get()
            ->groupBy(fn($r) => $r->tanggal->format('d/m/Y'));
        $pengeluaran = (clone $qE)->orderBy('tanggal')->get()
            ->groupBy(fn($r) => $r->tanggal->format('d/m/Y'));

        $allDates = $pemasukan->keys()->merge($pengeluaran->keys())->unique()->sort()->values();

        $this->chartData = $allDates->map(function ($tgl) use ($pemasukan, $pengeluaran) {
            $p = $pemasukan->get($tgl, collect())->sum('nominal');
            $e = $pengeluaran->get($tgl, collect())->sum('nominal');
            return [
                'tanggal'      => $tgl,
                'pemasukan'    => (float) $p,
                'pengeluaran'  => (float) $e,
                'laba'         => (float) ($p - $e),
            ];
        })->values()->toArray();

        $this->dispatch('updateChart', data: $this->chartData);
    }

    private function applyPeriodeFilter($query): void
    {
        if ($this->periode === 'harian') {
            $query->whereDate('tanggal', $this->filterTanggal);
        } elseif ($this->periode === 'mingguan') {
            $query->whereYear('tanggal', $this->filterTahun)
                  ->whereRaw('WEEK(tanggal) = ?', [(int) $this->filterMinggu]);
        } elseif ($this->periode === 'bulanan') {
            $query->whereYear('tanggal', $this->filterTahun)
                  ->whereMonth('tanggal', $this->filterBulan);
        } elseif ($this->periode === 'tahunan') {
            $query->whereYear('tanggal', $this->filterTahun);
        }
    }

    public function getSummaryProperty(): array
    {
        return [
            'total_pemasukan'   => $this->totalPemasukan,
            'total_pengeluaran' => $this->totalPengeluaran,
            'laba'              => $this->totalLaba,
            'dana_darurat'      => $this->danaDarurat,
            'laba_bersih'       => $this->totalLabaBersih,
        ];
    }

    public function getBreakdownKategoriProperty(): array
    {
        $qE = Pengeluaran::where('cabang', $this->cabang);
        $this->applyPeriodeFilter($qE);

        $data = $qE->selectRaw('kategori, SUM(nominal) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();

        $result = [];
        foreach (Pengeluaran::KATEGORI as $kat) {
            $result[$kat] = $data[$kat] ?? 0;
        }
        return $result;
    }

    public function getPemasukanListProperty()
    {
        $q = Pemasukan::where('cabang', $this->cabang);
        $this->applyPeriodeFilter($q);
        return $q->orderBy('tanggal', 'desc')->paginate(10, ['*'], 'pemasukanPage');
    }

    public function getPengeluaranListProperty()
    {
        $q = Pengeluaran::where('cabang', $this->cabang);
        $this->applyPeriodeFilter($q);
        return $q->orderBy('tanggal', 'desc')->paginate(10, ['*'], 'pengeluaranPage');
    }

    public function updatedPeriode(): void
    {
        $this->resetPage('pemasukanPage');
        $this->resetPage('pengeluaranPage');
        $this->loadData();
    }

    public function updatedFilterTahun(): void
    {
        $this->resetPage('pemasukanPage');
        $this->resetPage('pengeluaranPage');
        $this->loadData();
    }

    public function updatedFilterBulan(): void
    {
        $this->resetPage('pemasukanPage');
        $this->resetPage('pengeluaranPage');
        $this->loadData();
    }

    public function updatedFilterTanggal(): void
    {
        $this->resetPage('pemasukanPage');
        $this->resetPage('pengeluaranPage');
        $this->loadData();
    }

    public function updatedFilterMinggu(): void
    {
        $this->resetPage('pemasukanPage');
        $this->resetPage('pengeluaranPage');
        $this->loadData();
    }

    public function exportPdf()
    {
        return redirect()->route('laporan.export.pdf', [
            'cabang' => $this->cabang,
            'tahun'  => $this->filterTahun,
            'bulan'  => $this->periode === 'bulanan' ? $this->filterBulan : null,
        ]);
    }

    public function exportExcel()
    {
        return redirect()->route('laporan.export.excel', [
            'cabang' => $this->cabang,
            'tahun'  => $this->filterTahun,
            'bulan'  => $this->periode === 'bulanan' ? $this->filterBulan : null,
        ]);
    }

    public function render()
    {
        return view('livewire.laporan-cabang', [
            'summary'           => $this->summary,
            'breakdownKategori' => $this->breakdownKategori,
            'pemasukanList'     => $this->pemasukanList,
            'pengeluaranList'   => $this->pengeluaranList,
        ]);
    }
}