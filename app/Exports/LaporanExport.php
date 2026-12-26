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

class LaporanExport implements WithMultipleSheets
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

    public function sheets(): array
    {
        return [
            new LaporanSummarySheet($this->cabang, $this->tahun, $this->bulan),
            new LaporanPemasukanSheet($this->cabang, $this->tahun, $this->bulan),
            new LaporanPengeluaranSheet($this->cabang, $this->tahun, $this->bulan),
        ];
    }
}

class LaporanSummarySheet implements FromCollection, WithHeadings, WithTitle, WithStyles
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
        return 'Summary';
    }

    public function headings(): array
    {
        return ['Keterangan', 'Nominal'];
    }

    public function collection()
    {
        $queryPemasukan = Pemasukan::where('cabang', $this->cabang);
        $queryPengeluaran = Pengeluaran::where('cabang', $this->cabang);

        if ($this->bulan) {
            $queryPemasukan->whereMonth('tanggal', $this->bulan)
                ->whereYear('tanggal', $this->tahun);
            $queryPengeluaran->whereMonth('tanggal', $this->bulan)
                ->whereYear('tanggal', $this->tahun);
        } else {
            $queryPemasukan->whereYear('tanggal', $this->tahun);
            $queryPengeluaran->whereYear('tanggal', $this->tahun);
        }

        $totalPemasukan = (clone $queryPemasukan)->sum('nominal');
        $totalPengeluaran = (clone $queryPengeluaran)->sum('nominal');
        $danaDarurat = (clone $queryPengeluaran)->where('kategori', 'Dana Darurat')->sum('nominal');
        $laba = $totalPemasukan - $totalPengeluaran;
        $labaBersih = $laba - $danaDarurat;

        $rows = collect([
            ['Total Pemasukan', $totalPemasukan],
            ['Total Pengeluaran', $totalPengeluaran],
            ['Laba', $laba],
            ['Dana Darurat', $danaDarurat],
            ['Laba Bersih', $labaBersih],
            ['', ''],
            ['BREAKDOWN PENGELUARAN PER KATEGORI', ''],
        ]);

        foreach (Pengeluaran::KATEGORI as $kategori) {
            $total = (clone $queryPengeluaran)->where('kategori', $kategori)->sum('nominal');
            $rows->push([$kategori, $total]);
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

class LaporanPemasukanSheet implements FromCollection, WithHeadings, WithTitle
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
        return 'Pemasukan';
    }

    public function headings(): array
    {
        return ['Tanggal', 'Nominal', 'Memo'];
    }

    public function collection()
    {
        $query = Pemasukan::where('cabang', $this->cabang);

        if ($this->bulan) {
            $query->whereMonth('tanggal', $this->bulan)
                ->whereYear('tanggal', $this->tahun);
        } else {
            $query->whereYear('tanggal', $this->tahun);
        }

        return $query->orderBy('tanggal')->get()->map(fn($item) => [
            $item->tanggal->format('d/m/Y'),
            $item->nominal,
            $item->memo ?? '-',
        ]);
    }
}

class LaporanPengeluaranSheet implements FromCollection, WithHeadings, WithTitle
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
        return 'Pengeluaran';
    }

    public function headings(): array
    {
        return ['Tanggal', 'Kategori', 'Nominal', 'Keterangan'];
    }

    public function collection()
    {
        $query = Pengeluaran::where('cabang', $this->cabang);

        if ($this->bulan) {
            $query->whereMonth('tanggal', $this->bulan)
                ->whereYear('tanggal', $this->tahun);
        } else {
            $query->whereYear('tanggal', $this->tahun);
        }

        return $query->orderBy('tanggal')->get()->map(fn($item) => [
            $item->tanggal->format('d/m/Y'),
            $item->kategori,
            $item->nominal,
            $item->keterangan ?? '-',
        ]);
    }
}