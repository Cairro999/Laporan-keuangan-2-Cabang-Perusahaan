<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Menu;
use App\Models\TargetOmzet;
use Carbon\Carbon;

class DashboardHome extends Component
{
    public $today;
    public $bulan;
    public $tahun;

    // Hari ini
    public $pemasukanHariIniJ = 0;
    public $pemasukanHariIniU = 0;
    public $pengeluaranHariIniJ = 0;
    public $pengeluaranHariIniU = 0;
    public $labaHariIniJ = 0;
    public $labaHariIniU = 0;
    public $totalPemasukanHariIni = 0;
    public $totalPengeluaranHariIni = 0;
    public $totalLabaHariIni = 0;

    // Bulan ini
    public $pemasukanBulanJ = 0;
    public $pemasukanBulanU = 0;
    public $totalPemasukanBulan = 0;
    public $totalPengeluaranBulan = 0;
    public $danaDaruratBulan = 0;
    public $totalLabaBulan = 0;
    public $totalLabaBersihBulan = 0;

    // Target
    public $targetJ = 0;
    public $targetU = 0;
    public $progressJ = 0;
    public $progressU = 0;

    // Menu
    public $totalMenuJ = 0;
    public $totalMenuU = 0;
    public $menuHabisJ = 0;
    public $menuHabisU = 0;

    // Dana Darurat
    public $danaDaruratBulanIni = 0;
    public $danaDaruratTotal = 0;

    // Chart
    public $chartData = [];

    public function mount()
    {
        $this->today = Carbon::today()->format('Y-m-d');
        $this->bulan = Carbon::today()->month;
        $this->tahun = Carbon::today()->year;
        $this->loadData();
    }

    public function loadData()
    {
        // ── Data hari ini ──────────────────────────────────────────
        $this->pemasukanHariIniJ   = Pemasukan::where('cabang', 'jatiwaringin')->whereDate('tanggal', $this->today)->sum('nominal');
        $this->pemasukanHariIniU   = Pemasukan::where('cabang', 'umbulharjo')->whereDate('tanggal', $this->today)->sum('nominal');
        $this->pengeluaranHariIniJ = Pengeluaran::where('cabang', 'jatiwaringin')->whereDate('tanggal', $this->today)->sum('nominal');
        $this->pengeluaranHariIniU = Pengeluaran::where('cabang', 'umbulharjo')->whereDate('tanggal', $this->today)->sum('nominal');

        $this->labaHariIniJ            = $this->pemasukanHariIniJ - $this->pengeluaranHariIniJ;
        $this->labaHariIniU            = $this->pemasukanHariIniU - $this->pengeluaranHariIniU;
        $this->totalPemasukanHariIni   = $this->pemasukanHariIniJ + $this->pemasukanHariIniU;
        $this->totalPengeluaranHariIni = $this->pengeluaranHariIniJ + $this->pengeluaranHariIniU;
        $this->totalLabaHariIni        = $this->totalPemasukanHariIni - $this->totalPengeluaranHariIni;

        // ── Data bulan ini ─────────────────────────────────────────
        $this->pemasukanBulanJ = Pemasukan::where('cabang', 'jatiwaringin')
            ->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)->sum('nominal');
        $this->pemasukanBulanU = Pemasukan::where('cabang', 'umbulharjo')
            ->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)->sum('nominal');

        $this->totalPemasukanBulan   = $this->pemasukanBulanJ + $this->pemasukanBulanU;
        $this->totalPengeluaranBulan = Pengeluaran::whereMonth('tanggal', $this->bulan)
            ->whereYear('tanggal', $this->tahun)->sum('nominal');
        $this->danaDaruratBulan      = Pengeluaran::where('kategori', 'Dana Darurat')
            ->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun)->sum('nominal');

        $laba                       = $this->totalPemasukanBulan - $this->totalPengeluaranBulan;
        $this->totalLabaBulan       = $laba;
        $this->totalLabaBersihBulan = $laba - $this->danaDaruratBulan;

        // ── Dana Darurat ───────────────────────────────────────────
        $this->danaDaruratBulanIni = $this->danaDaruratBulan;
        $this->danaDaruratTotal    = Pengeluaran::where('kategori', 'Dana Darurat')->sum('nominal');

        // ── Target ─────────────────────────────────────────────────
        $tJ = TargetOmzet::where('cabang', 'jatiwaringin')
            ->where('bulan', $this->bulan)->where('tahun', $this->tahun)->first();
        $tU = TargetOmzet::where('cabang', 'umbulharjo')
            ->where('bulan', $this->bulan)->where('tahun', $this->tahun)->first();

        $this->targetJ   = $tJ ? $tJ->target : 0;
        $this->targetU   = $tU ? $tU->target : 0;
        $this->progressJ = $this->targetJ > 0 ? min(100, round(($this->pemasukanBulanJ / $this->targetJ) * 100)) : 0;
        $this->progressU = $this->targetU > 0 ? min(100, round(($this->pemasukanBulanU / $this->targetU) * 100)) : 0;

        // ── Menu ───────────────────────────────────────────────────
        $this->totalMenuJ = Menu::where('cabang', 'jatiwaringin')->count();
        $this->totalMenuU = Menu::where('cabang', 'umbulharjo')->count();
        $this->menuHabisJ = Menu::where('cabang', 'jatiwaringin')->where('status', 'habis')->count();
        $this->menuHabisU = Menu::where('cabang', 'umbulharjo')->where('status', 'habis')->count();

        // ── Chart 7 hari terakhir ──────────────────────────────────
        // Ambil semua data sekaligus (2 query, bukan 14)
        $start = Carbon::today()->subDays(6)->startOfDay();
        $end   = Carbon::today()->endOfDay();

        $pemasukanJ = Pemasukan::where('cabang', 'jatiwaringin')
            ->whereBetween('tanggal', [$start, $end])
            ->selectRaw('DATE(tanggal) as tgl, SUM(nominal) as total')
            ->groupBy('tgl')->pluck('total', 'tgl');

        $pemasukanU = Pemasukan::where('cabang', 'umbulharjo')
            ->whereBetween('tanggal', [$start, $end])
            ->selectRaw('DATE(tanggal) as tgl, SUM(nominal) as total')
            ->groupBy('tgl')->pluck('total', 'tgl');

        $pengeluaranJ = Pengeluaran::where('cabang', 'jatiwaringin')
            ->whereBetween('tanggal', [$start, $end])
            ->selectRaw('DATE(tanggal) as tgl, SUM(nominal) as total')
            ->groupBy('tgl')->pluck('total', 'tgl');

        $pengeluaranU = Pengeluaran::where('cabang', 'umbulharjo')
            ->whereBetween('tanggal', [$start, $end])
            ->selectRaw('DATE(tanggal) as tgl, SUM(nominal) as total')
            ->groupBy('tgl')->pluck('total', 'tgl');

        $this->chartData = collect(range(6, 0))->map(function ($i) use ($pemasukanJ, $pemasukanU, $pengeluaranJ, $pengeluaranU) {
            $date = Carbon::today()->subDays($i);
            $key  = $date->format('Y-m-d');

            $pJ = (float) ($pemasukanJ[$key]  ?? 0);
            $pU = (float) ($pemasukanU[$key]   ?? 0);
            $eJ = (float) ($pengeluaranJ[$key] ?? 0);
            $eU = (float) ($pengeluaranU[$key] ?? 0);

            $totalPemasukan   = $pJ + $pU;
            $totalPengeluaran = $eJ + $eU;
            $totalLaba        = $totalPemasukan - $totalPengeluaran;

            return [
                'tanggal'      => $date->format('d/m'),
                'jatiwaringin' => $pJ,
                'umbulharjo'   => $pU,
                'pemasukan'    => $totalPemasukan,
                'pengeluaran'  => $totalPengeluaran,
                'laba'         => $totalLaba,
            ];
        })->values()->toArray();

        $this->dispatch('updateDashboardChart', data: $this->chartData);
    }

    public function render()
    {
        return view('livewire.dashboard-home');
    }
}