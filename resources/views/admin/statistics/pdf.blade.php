<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Statistik Buku Tamu</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 6px; }
        .sub { color: #555; margin-bottom: 14px; }
        .box { border: 1px solid #ddd; padding: 10px; border-radius: 8px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; }
        th { background: #f3f4f6; text-align: left; }
        .kpi { display: inline-block; margin-right: 14px; }
        .muted { color: #666; }
    </style>
</head>
<body>

    <div class="title">Laporan Statistik Kunjungan</div>
    <div class="sub">
        Rentang:
        <b>{{ $from }}</b> s/d <b>{{ $to }}</b>
        <span class="muted">| Dicetak: {{ now()->format('d/m/Y H:i') }}</span>
    </div>

    <div class="box">
        <div class="kpi"><b>Total:</b> {{ $total }}</div>
        <div class="kpi"><b>Rata-rata durasi:</b> {{ $avgDurationMin !== null ? $avgDurationMin.' menit' : '-' }}</div>
    </div>

    <div class="box">
        <b>Ringkasan Status</b>
        <table>
            <thead>
                <tr><th>Status</th><th>Total</th></tr>
            </thead>
            <tbody>
                @forelse($byStatus as $row)
                    <tr>
                        <td>{{ ucfirst($row->status) }}</td>
                        <td>{{ $row->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="box">
        <b>Kunjungan per Hari</b>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Total</th></tr>
            </thead>
            <tbody>
                @forelse($perDay as $row)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($row->d)->format('d/m/Y') }}</td>
                        <td>{{ $row->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="box">
        <b>Statistik Bidang/Unit</b>
        <table>
            <thead>
                <tr><th>Bidang/Unit</th><th>Total</th></tr>
            </thead>
            <tbody>
                @forelse($byDepartment as $row)
                    <tr>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="box">
        <b>Distribusi Jam Kunjungan</b>
        <table>
            <thead>
                <tr><th>Jam</th><th>Total</th></tr>
            </thead>
            <tbody>
                @foreach($perHour as $row)
                    <tr>
                        <td>{{ $row['label'] }}</td>
                        <td>{{ $row['value'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="muted">
        Kesimpulan singkat:
        <ul>
            <li>Total kunjungan pada rentang tanggal ini adalah <b>{{ $total }}</b>.</li>
            <li>Status kunjungan dapat dilihat pada tabel ringkasan status untuk mengetahui dominasi (diajukan/diterima/selesai).</li>
            <li>Bidang yang paling sering dituju dan jam kunjungan tersibuk bisa dipakai untuk evaluasi jam layanan.</li>
        </ul>
    </div>

</body>
</html>
