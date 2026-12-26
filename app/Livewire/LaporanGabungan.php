<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Illuminate\Pagination\LengthAwarePaginator;

class LaporanGabungan extends Component
{
    public string $periode        = 'bulanan';
    public string $filterTahun   = '';
    public string $filterBulan   = '';
    public string $filterTanggal = '';
    public string $filterMinggu  = '';

    public int $pageJ = 1;
    public int $pageU = 1;

    const CABANG = ['jatiwaringin', 'umbulharjo'];

    // Grand total
    public float $grandPemasukan   = 0;
    public float $grandPengeluaran = 0;
    public float $grandDanaDarurat = 0;
    public float $grandLaba        = 0;
    public float $grandLabaBersih  = 0;

    // Per cabang
    public float $totalPemasukanJ   = 0;
    public float $totalPengeluaranJ = 0;
    public float $danaDaruratJ      = 0;
    public float $totalLabaJ        = 0;
    public float $totalLabaBersihJ  = 0;

    public float $totalPemasukanU   = 0;
    public float $totalPengeluaranU = 0;
    public float $danaDaruratU      = 0;
    public float $totalLabaU        = 0;
    public float $totalLabaBersihU  = 0;

    public array $chartData        = [];
    public array $dataJatiwaringin = [];
    public array $dataUmbulharjo   = [];

    public function mount(): void
    {
        $this->filterTahun   = now()->format('Y');
        $this->filterBulan   = now()->format('m');
        $this->filterTanggal = now()->format('Y-m-d');
        $this->filterMinggu  = (string) now()->weekOfYear;
        $this->loadData();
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

    public function loadData(): void
    {
        // ── Jatiwaringin ───────────────────────────────────────────
        $qPJ = Pemasukan::where('cabang', 'jatiwaringin');
        $qEJ = Pengeluaran::where('cabang', 'jatiwaringin');
        $this->applyPeriodeFilter($qPJ);
        $this->applyPeriodeFilter($qEJ);

        $this->totalPemasukanJ   = (float) (clone $qPJ)->sum('nominal');
        $this->totalPengeluaranJ = (float) (clone $qEJ)->sum('nominal');
        $this->danaDaruratJ      = (float) (clone $qEJ)->where('kategori', 'Dana Darurat')->sum('nominal');
        $this->totalLabaJ        = $this->totalPemasukanJ - $this->totalPengeluaranJ;
        $this->totalLabaBersihJ  = $this->totalLabaJ - $this->danaDaruratJ;

        // ── Umbulharjo ─────────────────────────────────────────────
        $qPU = Pemasukan::where('cabang', 'umbulharjo');
        $qEU = Pengeluaran::where('cabang', 'umbulharjo');
        $this->applyPeriodeFilter($qPU);
        $this->applyPeriodeFilter($qEU);

        $this->totalPemasukanU   = (float) (clone $qPU)->sum('nominal');
        $this->totalPengeluaranU = (float) (clone $qEU)->sum('nominal');
        $this->danaDaruratU      = (float) (clone $qEU)->where('kategori', 'Dana Darurat')->sum('nominal');
        $this->totalLabaU        = $this->totalPemasukanU - $this->totalPengeluaranU;
        $this->totalLabaBersihU  = $this->totalLabaU - $this->danaDaruratU;

        // ── Grand Total ────────────────────────────────────────────
        $this->grandPemasukan   = $this->totalPemasukanJ + $this->totalPemasukanU;
        $this->grandPengeluaran = $this->totalPengeluaranJ + $this->totalPengeluaranU;
        $this->grandDanaDarurat = $this->danaDaruratJ + $this->danaDaruratU;
        $this->grandLaba        = $this->grandPemasukan - $this->grandPengeluaran;
        $this->grandLabaBersih  = $this->grandLaba - $this->grandDanaDarurat;

        // ── Data tabel per cabang (full array untuk paginate) ──────
        $this->dataJatiwaringin = $this->getTableData('jatiwaringin');
        $this->dataUmbulharjo   = $this->getTableData('umbulharjo');

        // ── Chart data ─────────────────────────────────────────────
        $this->chartData = [
            'jatiwaringin' => [
                'pemasukan'   => $this->totalPemasukanJ,
                'pengeluaran' => $this->totalPengeluaranJ,
                'laba'        => $this->totalLabaBersihJ,
            ],
            'umbulharjo' => [
                'pemasukan'   => $this->totalPemasukanU,
                'pengeluaran' => $this->totalPengeluaranU,
                'laba'        => $this->totalLabaBersihU,
            ],
        ];

        $this->dispatch('updateChartGabungan', data: $this->chartData);
    }

    private function getTableData(string $cabang): array
    {
        $qP = Pemasukan::where('cabang', $cabang);
        $qE = Pengeluaran::where('cabang', $cabang);
        $this->applyPeriodeFilter($qP);
        $this->applyPeriodeFilter($qE);

        $pemasukan   = $qP->orderBy('tanggal')->get()->groupBy(fn($r) => $r->tanggal->format('d/m/Y'));
        $pengeluaran = $qE->orderBy('tanggal')->get()->groupBy(fn($r) => $r->tanggal->format('d/m/Y'));
        $allDates    = $pemasukan->keys()->merge($pengeluaran->keys())->unique()->sort()->values();

        return $allDates->map(function ($tgl) use ($pemasukan, $pengeluaran) {
            $p  = $pemasukan->get($tgl, collect())->sum('nominal');
            $e  = $pengeluaran->get($tgl, collect())->sum('nominal');
            $dd = $pengeluaran->get($tgl, collect())->where('kategori', 'Dana Darurat')->sum('nominal');
            return [
                'tanggal'      => $tgl,
                'pemasukan'    => (float) $p,
                'pengeluaran'  => (float) $e,
                'dana_darurat' => (float) $dd,
                'laba'         => (float) ($p - $e),
                'laba_bersih'  => (float) ($p - $e - $dd),
            ];
        })->values()->toArray();
    }

    private function paginateArray(array $data, int $page, int $perPage = 10): LengthAwarePaginator
    {
        $total      = count($data);
        $offset     = ($page - 1) * $perPage;
        $items      = array_slice($data, $offset, $perPage);

        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            ['path' => request()->url()]
        );
    }

    public function updatedPageJ(): void { /* re-render otomatis */ }
    public function updatedPageU(): void { /* re-render otomatis */ }

    private function resetPages(): void
    {
        $this->pageJ = 1;
        $this->pageU = 1;
    }

    public function updatedPeriode(): void       { $this->resetPages(); $this->loadData(); }
    public function updatedFilterTahun(): void   { $this->resetPages(); $this->loadData(); }
    public function updatedFilterBulan(): void   { $this->resetPages(); $this->loadData(); }
    public function updatedFilterTanggal(): void { $this->resetPages(); $this->loadData(); }
    public function updatedFilterMinggu(): void  { $this->resetPages(); $this->loadData(); }

    public function getBreakdownKategoriAllProperty(): array
    {
        $q = Pengeluaran::query();
        $this->applyPeriodeFilter($q);
        $data = $q->selectRaw('kategori, SUM(nominal) as total')
            ->groupBy('kategori')->pluck('total', 'kategori')->toArray();

        $result = [];
        foreach (Pengeluaran::KATEGORI as $kat) {
            $result[$kat] = $data[$kat] ?? 0;
        }
        return $result;
    }

    public function getBreakdownKategoriPerCabangProperty(): array
    {
        $result = [];
        foreach (self::CABANG as $cabang) {
            $q = Pengeluaran::where('cabang', $cabang);
            $this->applyPeriodeFilter($q);
            $data = $q->selectRaw('kategori, SUM(nominal) as total')
                ->groupBy('kategori')->pluck('total', 'kategori')->toArray();
            $cabangResult = [];
            foreach (Pengeluaran::KATEGORI as $kat) {
                $cabangResult[$kat] = $data[$kat] ?? 0;
            }
            $result[$cabang] = $cabangResult;
        }
        return $result;
    }

    public function exportPdf()
    {
        return redirect()->route('laporan.gabungan.export.pdf', [
            'tahun' => $this->filterTahun,
            'bulan' => $this->periode === 'bulanan' ? $this->filterBulan : null,
        ]);
    }

    public function exportExcel()
    {
        return redirect()->route('laporan.gabungan.export.excel', [
            'tahun' => $this->filterTahun,
            'bulan' => $this->periode === 'bulanan' ? $this->filterBulan : null,
        ]);
    }

    public function render()
    {
        return view('livewire.laporan-gabungan', [
            'breakdownKategoriAll'       => $this->breakdownKategoriAll,
            'breakdownKategoriPerCabang' => $this->breakdownKategoriPerCabang,
            'kategoriList'               => Pengeluaran::KATEGORI,
            'paginatedJ'                 => $this->paginateArray($this->dataJatiwaringin, $this->pageJ),
            'paginatedU'                 => $this->paginateArray($this->dataUmbulharjo, $this->pageU),
        ]);
    }
}