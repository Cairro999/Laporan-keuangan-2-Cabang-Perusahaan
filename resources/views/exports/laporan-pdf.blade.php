<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ ucfirst($cabang) }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p { margin: 2px 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { background: #dc2626; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border-bottom: 1px solid #eee; }
        .summary { margin-top: 16px; display: flex; gap: 16px; }
        .card { background: #f9f9f9; border: 1px solid #eee; padding: 10px 16px; border-radius: 6px; }
        .card p { font-size: 11px; color: #888; }
        .card span { font-size: 15px; font-weight: bold; }
        .green { color: #16a34a; }
        .red { color: #dc2626; }
        .amber { color: #d97706; }
    </style>
</head>
<body>
    <h1>Laporan Keuangan — {{ ucfirst($cabang) }}</h1>
    <p>Periode: {{ $bulan ? date('F', mktime(0,0,0,(int)$bulan,1)) . ' ' : '' }}{{ $tahun }}</p>
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <div class="summary">
        <div class="card">
            <p>Total Pemasukan</p>
            <span class="green">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
        </div>
        <div class="card">
            <p>Total Pengeluaran</p>
            <span class="red">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
        </div>
        <div class="card">
            <p>Laba Bersih</p>
            <span class="amber">Rp {{ number_format($totalLaba, 0, ',', '.') }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
                <th>Laba Bersih</th>
                <th>Memo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            <tr>
                <td>{{ $record->tanggal->format('d/m/Y') }}</td>
                <td class="green">Rp {{ number_format($record->pemasukan, 0, ',', '.') }}</td>
                <td class="red">Rp {{ number_format($record->pengeluaran, 0, ',', '.') }}</td>
                <td class="amber">Rp {{ number_format($record->laba, 0, ',', '.') }}</td>
                <td>{{ $record->memo ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>