<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Exports\LaporanGabunganExport;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    // ==================
    // LAPORAN CABANG
    // ==================

    public function exportExcel(string $cabang, string $tahun, ?string $bulan = null)
    {
        $namaFile = 'laporan-' . $cabang . '-' . $tahun . ($bulan ? '-' . $bulan : '') . '.xlsx';

        return Excel::download(new LaporanExport($cabang, $tahun, $bulan), $namaFile);
    }

    public function exportPdf(string $cabang, string $tahun, ?string $bulan = null)
    {
        $queryPemasukan = Pemasukan::where('cabang', $cabang);
        $queryPengeluaran = Pengeluaran::where('cabang', $cabang);

        if ($bulan) {
            $queryPemasukan->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            $queryPengeluaran->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        } else {
            $queryPemasukan->whereYear('tanggal', $tahun);
            $queryPengeluaran->whereYear('tanggal', $tahun);
        }

        $totalPemasukan = (clone $queryPemasukan)->sum('nominal');
        $totalPengeluaran = (clone $queryPengeluaran)->sum('nominal');
        $danaDarurat = (clone $queryPengeluaran)->where('kategori', 'Dana Darurat')->sum('nominal');
        $laba = $totalPemasukan - $totalPengeluaran;
        $labaBersih = $laba - $danaDarurat;

        $breakdownKategori = [];
        foreach (Pengeluaran::KATEGORI as $kategori) {
            $breakdownKategori[$kategori] = (clone $queryPengeluaran)
                ->where('kategori', $kategori)
                ->sum('nominal');
        }

        $data = [
            'cabang' => $cabang,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'summary' => [
                'total_pemasukan' => $totalPemasukan,
                'total_pengeluaran' => $totalPengeluaran,
                'laba' => $laba,
                'dana_darurat' => $danaDarurat,
                'laba_bersih' => $labaBersih,
            ],
            'breakdownKategori' => $breakdownKategori,
            'pemasukanList' => (clone $queryPemasukan)->orderBy('tanggal')->get(),
            'pengeluaranList' => (clone $queryPengeluaran)->orderBy('tanggal')->get(),
        ];

        $namaFile = 'laporan-' . $cabang . '-' . $tahun . ($bulan ? '-' . $bulan : '') . '.pdf';

        $pdf = Pdf::loadView('laporan.pdf-cabang', $data)->setPaper('a4', 'portrait');

        return $pdf->download($namaFile);
    }

    // ==================
    // LAPORAN GABUNGAN
    // ==================

    public function exportGabunganExcel(string $tahun, ?string $bulan = null)
    {
        $namaFile = 'laporan-gabungan-' . $tahun . ($bulan ? '-' . $bulan : '') . '.xlsx';

        return Excel::download(new LaporanGabunganExport($tahun, $bulan), $namaFile);
    }

    public function exportGabunganPdf(string $tahun, ?string $bulan = null)
    {
        $cabangList = ['jatiwaringin', 'umbulharjo'];

        // Summary semua cabang
        $qp = Pemasukan::query();
        $qk = Pengeluaran::query();

        if ($bulan) {
            $qp->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            $qk->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        } else {
            $qp->whereYear('tanggal', $tahun);
            $qk->whereYear('tanggal', $tahun);
        }

        $allPemasukan = (clone $qp)->sum('nominal');
        $allPengeluaran = (clone $qk)->sum('nominal');
        $allDanaDarurat = (clone $qk)->where('kategori', 'Dana Darurat')->sum('nominal');
        $allLaba = $allPemasukan - $allPengeluaran;
        $allLabaBersih = $allLaba - $allDanaDarurat;

        $summaryAll = [
            'total_pemasukan' => $allPemasukan,
            'total_pengeluaran' => $allPengeluaran,
            'laba' => $allLaba,
            'dana_darurat' => $allDanaDarurat,
            'laba_bersih' => $allLabaBersih,
        ];

        // Summary & breakdown per cabang
        $summaryPerCabang = [];
        $breakdownKategoriPerCabang = [];

        foreach ($cabangList as $cabang) {
            $qpc = Pemasukan::where('cabang', $cabang);
            $qkc = Pengeluaran::where('cabang', $cabang);

            if ($bulan) {
                $qpc->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
                $qkc->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            } else {
                $qpc->whereYear('tanggal', $tahun);
                $qkc->whereYear('tanggal', $tahun);
            }

            $p = (clone $qpc)->sum('nominal');
            $k = (clone $qkc)->sum('nominal');
            $dd = (clone $qkc)->where('kategori', 'Dana Darurat')->sum('nominal');
            $l = $p - $k;
            $lb = $l - $dd;

            $summaryPerCabang[$cabang] = [
                'total_pemasukan' => $p,
                'total_pengeluaran' => $k,
                'laba' => $l,
                'dana_darurat' => $dd,
                'laba_bersih' => $lb,
            ];

            $breakdown = [];
            foreach (Pengeluaran::KATEGORI as $kategori) {
                $breakdown[$kategori] = (clone $qkc)->where('kategori', $kategori)->sum('nominal');
            }
            $breakdownKategoriPerCabang[$cabang] = $breakdown;
        }

        // Breakdown kategori semua cabang
        $breakdownKategoriAll = [];
        foreach (Pengeluaran::KATEGORI as $kategori) {
            $breakdownKategoriAll[$kategori] = (clone $qk)->where('kategori', $kategori)->sum('nominal');
        }

        $data = [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'summaryAll' => $summaryAll,
            'summaryPerCabang' => $summaryPerCabang,
            'breakdownKategoriAll' => $breakdownKategoriAll,
            'breakdownKategoriPerCabang' => $breakdownKategoriPerCabang,
            'kategoriList' => Pengeluaran::KATEGORI,
        ];

        $namaFile = 'laporan-gabungan-' . $tahun . ($bulan ? '-' . $bulan : '') . '.pdf';

        $pdf = Pdf::loadView('laporan.pdf-gabungan', $data)->setPaper('a4', 'portrait');

        return $pdf->download($namaFile);
    }
}