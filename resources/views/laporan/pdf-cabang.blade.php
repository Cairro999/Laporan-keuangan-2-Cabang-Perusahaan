<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ ucfirst($cabang) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { font-size: 18px; font-weight: bold; }
        .header p { font-size: 12px; color: #666; margin-top: 4px; }
        .section { margin-bottom: 20px; }
        .section-title { font-size: 13px; font-weight: bold; background: #f0f0f0; padding: 6px 10px; margin-bottom: 8px; border-left: 4px solid #333; }
        .summary-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 20px; }
        .summary-card { border: 1px solid #ddd; border-radius: 4px; padding: 8px; text-align: center; }
        .summary-card .label { font-size: 10px; color: #666; margin-bottom: 4px; }
        .summary-card .value { font-size: 12px; font-weight: bold; }
        .green { color: #16a34a; }
        .red { color: #dc2626; }
        .blue { color: #2563eb; }
        .yellow { color: #d97706; }
        .purple { color: #7c3aed; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table th { background: #f0f0f0; padding: 7px 8px; text-align: left; font-size: 11px; border: 1px solid #ddd; }
        table td { padding: 6px 8px; font-size: 11px; border: 1px solid #ddd; }
        table tr:nth-child(even) { background: #fafafa; }
        table tfoot td { font-weight: bold; background: #f0f0f0; }
        .text-right { text-align: right; }
        .badge { padding: 2px 8px; border-radius: 10px; font-size: 10px; }
        .badge-yellow { background: #fef3c7; color: #d97706; }
        .badge-gray { background: #f3f4f6; color: #4b5563; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <div class="header">
        <h1>Laporan Keuangan - {{ ucfirst($cabang) }}</h1>
        <p>
            Periode:
            @if($bulan)
                {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}
            @else
                Tahun {{ $tahun }}
            @endif
        </p>
        <p>Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="summary-grid">
        <div class="summary-card">
            <div class="label">Total Pemasukan</div>
            <div class="value green">Rp {{ number_format($summary['total_pemasukan'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Pengeluaran</div>
            <div class="value red">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Laba</div>
            <div class="value blue">Rp {{ number_format($summary['laba'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Dana Darurat</div>
            <div class="value yellow">Rp {{ number_format($summary['dana_darurat'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Laba Bersih</div>
            <div class="value purple">Rp {{ number_format($summary['laba_bersih'], 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- BREAKDOWN KATEGORI --}}
    <div class="section">
        <div class="section-title">Breakdown Pengeluaran Per Kategori</div>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">% dari Pengeluaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($breakdownKategori as $kategori => $total)
                    <tr>
                        <td>
                            <span class="badge {{ $kategori === 'Dana Darurat' ? 'badge-yellow' : 'badge-gray' }}">
                                {{ $kategori }}
                            </span>
                        </td>
                        <td class="text-right {{ $total > 0 ? 'red' : '' }}">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </td>
                        <td class="text-right">
                            @if($summary['total_pengeluaran'] > 0)
                                {{ number_format(($total / $summary['total_pengeluaran']) * 100, 1) }}%
                            @else
                                0%
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="text-right red">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</td>
                    <td class="text-right">100%</td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- DETAIL PEMASUKAN --}}
    <div class="section">
        <div class="section-title">Detail Pemasukan</div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th class="text-right">Nominal</th>
                    <th>Memo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pemasukanList as $item)
                    <tr>
                        <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="text-right green">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td>{{ $item->memo ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align:center; color:#999;">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="text-right green">Rp {{ number_format($summary['total_pemasukan'], 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- DETAIL PENGELUARAN --}}
    <div class="section">
        <div class="section-title">Detail Pengeluaran</div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th class="text-right">Nominal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengeluaranList as $item)
                    <tr>
                        <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge {{ $item->kategori === 'Dana Darurat' ? 'badge-yellow' : 'badge-gray' }}">
                                {{ $item->kategori }}
                            </span>
                        </td>
                        <td class="text-right red">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; color:#999;">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2">Total</td>
                    <td class="text-right red">Rp {{ number_format($summary['total_pengeluaran'], 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="footer">
        Ampera Keuangan &copy; {{ now()->year }}
    </div>
</body>
</html>