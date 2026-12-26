<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\TargetOmzet as TargetOmzetModel;
use App\Models\Pemasukan;
use Carbon\Carbon;

class TargetOmzet extends Component
{
    public $filterBulan;
    public $filterTahun;

    public $targetJ = 0;
    public $targetU = 0;
    public $pemasukanJ = 0;
    public $pemasukanU = 0;
    public $progressJ = 0;
    public $progressU = 0;

    public $inputTargetJ = 0;
    public $inputTargetU = 0;
    public $showModal = false;

    // Notifikasi duplikat di modal
    public $isTargetJSudahAda = false;
    public $isTargetUSudahAda = false;

    // Riwayat 12 bulan
    public array $riwayat = [];

    public function mount()
    {
        $this->filterBulan = Carbon::today()->month;
        $this->filterTahun = Carbon::today()->year;
        $this->loadData();
    }

    public function loadData()
    {
        $j = TargetOmzetModel::where('cabang', 'jatiwaringin')
            ->where('bulan', $this->filterBulan)
            ->where('tahun', $this->filterTahun)
            ->first();

        $u = TargetOmzetModel::where('cabang', 'umbulharjo')
            ->where('bulan', $this->filterBulan)
            ->where('tahun', $this->filterTahun)
            ->first();

        $this->targetJ = $j ? $j->target : 0;
        $this->targetU = $u ? $u->target : 0;
        $this->inputTargetJ = $this->targetJ;
        $this->inputTargetU = $this->targetU;

        // Cek apakah target sudah ada (untuk notifikasi di modal)
        $this->isTargetJSudahAda = $j !== null;
        $this->isTargetUSudahAda = $u !== null;

        // Pemasukan bulan yang dipilih
        $this->pemasukanJ = (float) Pemasukan::where('cabang', 'jatiwaringin')
            ->whereMonth('tanggal', $this->filterBulan)
            ->whereYear('tanggal', $this->filterTahun)
            ->sum('nominal');

        $this->pemasukanU = (float) Pemasukan::where('cabang', 'umbulharjo')
            ->whereMonth('tanggal', $this->filterBulan)
            ->whereYear('tanggal', $this->filterTahun)
            ->sum('nominal');

        $this->progressJ = $this->targetJ > 0
            ? min(100, round(($this->pemasukanJ / $this->targetJ) * 100))
            : 0;

        $this->progressU = $this->targetU > 0
            ? min(100, round(($this->pemasukanU / $this->targetU) * 100))
            : 0;

        $this->loadRiwayat();
    }

    public function loadRiwayat()
    {
        $tahun = (int) $this->filterTahun;
        $riwayat = [];

        // Ambil semua target tahun ini sekaligus (2 query saja)
        $targetsJ = TargetOmzetModel::where('cabang', 'jatiwaringin')
            ->where('tahun', $tahun)
            ->pluck('target', 'bulan');

        $targetsU = TargetOmzetModel::where('cabang', 'umbulharjo')
            ->where('tahun', $tahun)
            ->pluck('target', 'bulan');

        // Ambil total pemasukan per bulan sekaligus (group by month)
        $pemasukanJ = Pemasukan::where('cabang', 'jatiwaringin')
            ->whereYear('tanggal', $tahun)
            ->selectRaw('MONTH(tanggal) as bulan, SUM(nominal) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $pemasukanU = Pemasukan::where('cabang', 'umbulharjo')
            ->whereYear('tanggal', $tahun)
            ->selectRaw('MONTH(tanggal) as bulan, SUM(nominal) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $tJ = (float) ($targetsJ[$bulan] ?? 0);
            $tU = (float) ($targetsU[$bulan] ?? 0);
            $pJ = (float) ($pemasukanJ[$bulan] ?? 0);
            $pU = (float) ($pemasukanU[$bulan] ?? 0);

            $persenJ = $tJ > 0 ? round(($pJ / $tJ) * 100) : null;
            $persenU = $tU > 0 ? round(($pU / $tU) * 100) : null;

            $riwayat[] = [
                'bulan'      => $bulan,
                'nama_bulan' => Carbon::createFromDate(2000, $bulan, 1)->translatedFormat('F'),
                'targetJ'    => $tJ,
                'targetU'    => $tU,
                'pemasukanJ' => $pJ,
                'pemasukanU' => $pU,
                'persenJ'    => $persenJ,
                'persenU'    => $persenU,
                'statusJ'    => $this->getStatus($persenJ, $tJ),
                'statusU'    => $this->getStatus($persenU, $tU),
            ];
        }

        $this->riwayat = $riwayat;
    }

    private function getStatus(?int $persen, float $target): string
    {
        if ($target <= 0) return 'belum_diset';
        if ($persen === null) return 'belum_diset';
        if ($persen >= 100) return 'tercapai';
        if ($persen >= 80) return 'hampir';
        return 'belum';
    }

    public function updatedFilterBulan()
    {
        $this->loadData();
    }

    public function updatedFilterTahun()
    {
        $this->loadData();
    }

    public function openModal()
    {
        $this->showModal = true;
    }

    public function saveTarget()
    {
        $this->validate([
            'inputTargetJ' => 'required|numeric|min:0',
            'inputTargetU' => 'required|numeric|min:0',
        ]);

        TargetOmzetModel::updateOrCreate(
            ['cabang' => 'jatiwaringin', 'bulan' => $this->filterBulan, 'tahun' => $this->filterTahun],
            ['target' => $this->inputTargetJ]
        );

        TargetOmzetModel::updateOrCreate(
            ['cabang' => 'umbulharjo', 'bulan' => $this->filterBulan, 'tahun' => $this->filterTahun],
            ['target' => $this->inputTargetU]
        );

        $this->showModal = false;
        $this->loadData();
        $this->dispatch('toast-success', message: 'Target omzet berhasil disimpan!');
    }

    public function render()
    {
        return view('livewire.target-omzet');
    }
}