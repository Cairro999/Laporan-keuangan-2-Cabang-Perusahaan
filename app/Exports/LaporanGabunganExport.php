<?php

namespace App\Exports;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanGabunganExport implements WithMultipleSheets
{
    protected string $tahun;
    protected ?string $bulan;

    const CABANG = ['jatiwaringin', 'umbulharjo'];

    public function __construct(string $tahun, ?string $bulan = null)
    {
        $this->tahun = $tahun;
        $this->bulan = $bulan;
    }

    public function sheets(): array
    {
        $sheets = [new LaporanGabunganSummarySheet($this->tahun, $this->bulan)];

        foreach (self::CABANG as $cabang) {
            $sheets[] = new LaporanGabunganCabangSheet($cabang, $this->tahun, $this->bulan);
        }

        return $sheets;
    }
}

class LaporanGabunganSummarySheet implements FromCollection, WithHeadings, WithTitle, WithStyles
{
    protected string $tahun;
    protected ?string $bulan;

    const CABANG = ['jatiwaringin', 'umbulharjo'];

    public function __construct(string $tahun, ?string $bulan = null)
    {
        $this->tahun = $tahun;
        $this->bulan = $bulan;
    }

    public function title(): string
    {
        return 'Summary Gabungan';
    }

    public function headings(): array
    {
        return ['Keterangan', 'Total Semua Cabang', ...array_map('ucfirst', self::CABANG)];
    }

    public function collection()
    {
        $summaries = [];

        // All cabang
        $qp = Pemasukan::query();
        $qk = Pengeluaran::query();

        if ($this->bulan) {
            $qp->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun);
            $qk->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun);
        } else {
            $qp->whereYear('tanggal', $this->tahun);
            $qk->whereYear('tanggal', $this->tahun);
        }

        $allPemasukan = (clone $qp)->sum('nominal');
        $allPengeluaran = (clone $qk)->sum('nominal');
        $allDanaDarurat = (clone $qk)->where('kategori', 'Dana Darurat')->sum('nominal');
        $allLaba = $allPemasukan - $allPengeluaran;
        $allLabaBersih = $allLaba - $allDanaDarurat;

        // Per cabang
        $perCabang = [];
        foreach (self::CABANG as $cabang) {
            $qpc = Pemasukan::where('cabang', $cabang);
            $qkc = Pengeluaran::where('cabang', $cabang);

            if ($this->bulan) {
                $qpc->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun);
                $qkc->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun);
            } else {
                $qpc->whereYear('tanggal', $this->tahun);
                $qkc->whereYear('tanggal', $this->tahun);
            }

            $p = (clone $qpc)->sum('nominal');
            $k = (clone $qkc)->sum('nominal');
            $dd = (clone $qkc)->where('kategori', 'Dana Darurat')->sum('nominal');
            $l = $p - $k;
            $lb = $l - $dd;

            $perCabang[$cabang] = [
                'pemasukan' => $p,
                'pengeluaran' => $k,
                'laba' => $l,
                'dana_darurat' => $dd,
                'laba_bersih' => $lb,
            ];
        }

        $rows = collect([
            ['Total Pemasukan', $allPemasukan, ...array_column($perCabang, 'pemasukan')],
            ['Total Pengeluaran', $allPengeluaran, ...array_column($perCabang, 'pengeluaran')],
            ['Laba', $allLaba, ...array_column($perCabang, 'laba')],
            ['Dana Darurat', $allDanaDarurat, ...array_column($perCabang, 'dana_darurat')],
            ['Laba Bersih', $allLabaBersih, ...array_column($perCabang, 'laba_bersih')],
            ['', '', ''],
            ['BREAKDOWN PENGELUARAN PER KATEGORI', '', ''],
        ]);

        foreach (Pengeluaran::KATEGORI as $kategori) {
            $allTotal = (clone $qk)->where('kategori', $kategori)->sum('nominal');
            $cabangTotals = [];
            foreach (self::CABANG as $cabang) {
                $qkc = Pengeluaran::where('cabang', $cabang)->where('kategori', $kategori);
                if ($this->bulan) {
                    $qkc->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun);
                } else {
                    $qkc->whereYear('tanggal', $this->tahun);
                }
                $cabangTotals[] = $qkc->sum('nominal');
            }
            $rows->push([$kategori, $allTotal, ...$cabangTotals]);
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
            7 => ['font' => ['bold' => true]],
        ];
    }
}

class LaporanGabunganCabangSheet implements FromCollection, WithHeadings, WithTitle
{
    protected string $cabang;
    protected string $tahun;
    protected ?string $bulan;

    public function __construct(string $cabang, string $tahun, ?string $bulan = null)
    {
        $this->cabang = $cabang;
        $this->tahun = $tahun;
        $this->bulan = $bulan;
    }

    public function title(): string
    {
        return ucfirst($this->cabang);
    }

    public function headings(): array
    {
        return ['Tanggal', 'Tipe', 'Kategori', 'Nominal', 'Keterangan/Memo'];
    }

    public function collection()
    {
        $queryP = Pemasukan::where('cabang', $this->cabang);
        $queryK = Pengeluaran::where('cabang', $this->cabang);

        if ($this->bulan) {
            $queryP->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun);
            $queryK->whereMonth('tanggal', $this->bulan)->whereYear('tanggal', $this->tahun);
        } else {
            $queryP->whereYear('tanggal', $this->tahun);
            $queryK->whereYear('tanggal', $this->tahun);
        }

        $pemasukan = $queryP->orderBy('tanggal')->get()->map(fn($item) => [
            $item->tanggal->format('d/m/Y'),
            'Pemasukan',
            '-',
            $item->nominal,
            $item->memo ?? '-',
        ]);

        $pengeluaran = $queryK->orderBy('tanggal')->get()->map(fn($item) => [
            $item->tanggal->format('d/m/Y'),
            'Pengeluaran',
            $item->kategori,
            $item->nominal,
            $item->keterangan ?? '-',
        ]);

        return $pemasukan->merge($pengeluaran)->sortBy(fn($item) => $item[0]);
    }
}