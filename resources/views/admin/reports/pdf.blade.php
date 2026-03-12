<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $appSetting->app_name ?? 'Buku Tamu Digital' }} - Laporan Kunjungan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        .header { display: table; width: 100%; margin-bottom: 10px; }
        .logo { width: 70px; height: 70px; border: 1px solid #ddd; border-radius: 10px; overflow: hidden; display: table-cell; vertical-align: middle; text-align: center; }
        .logo img { width: 70px; height: 70px; object-fit: cover; }
        .titlewrap { display: table-cell; vertical-align: top; padding-left: 12px; }
        .title { font-size: 16px; font-weight: bold; margin-bottom: 4px; }
        .sub { font-size: 11px; color: #444; margin-bottom: 3px; }
        .meta { font-size: 10px; color: #444; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 7px; vertical-align: top; }
        th { background: #f3f4f6; font-weight: bold; text-align: left; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 10px; font-size: 10px; }
        .b-green { background: #e8fff1; border: 1px solid #bde7c8; }
        .b-yellow { background: #fff7d6; border: 1px solid #f0dc93; }
        .b-red { background: #ffe9e9; border: 1px solid #f2b2b2; }
        .muted { color: #666; font-size: 10px; }
        .footer { margin-top: 10px; font-size: 10px; color: #666; }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">
            @if($appSetting->logo_path)
                {{-- DomPDF butuh path fisik --}}
                <img src="{{ public_path('storage/' . $appSetting->logo_path) }}" alt="logo">
            @else
                <div class="muted" style="padding-top:28px;">NO LOGO</div>
            @endif
        </div>
        <div class="titlewrap">
            <div class="title">{{ $appSetting->app_name ?? 'Buku Tamu Digital' }}</div>
            <div class="sub">{{ $appSetting->institution_name ?? 'Diskominfo Kabupaten Bogor' }}</div>
            @if($appSetting->address)
                <div class="sub">{{ $appSetting->address }}</div>
            @endif
        </div>
    </div>

    <div class="meta">
        <div><b>Periode:</b> {{ $from }} s/d {{ $to }}</div>
        <div><b>Status:</b> {{ $status !== '' ? strtoupper($status) : 'SEMUA' }}</div>
        <div><b>Pencarian:</b> {{ $q !== '' ? $q : '-' }}</div>
        <div><b>Dicetak:</b> {{ $generatedAt }}</div>
        <div class="muted">Catatan: PDF dibatasi maksimal 500 baris untuk menjaga performa.</div>
    </div>

    <table>
        <thead>
        <tr>
            <th style="width: 10%;">Waktu</th>
            <th style="width: 10%;">Kode</th>
            <th style="width: 14%;">Nama</th>
            <th style="width: 14%;">Instansi</th>
            <th style="width: 12%;">Bidang/Unit</th>
            <th style="width: 12%;">Pegawai</th>
            <th style="width: 18%;">Tujuan</th>
            <th style="width: 10%;">Status</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $v)
            @php
                $badge = match($v->status) {
                    'diterima' => 'b-green',
                    'diajukan' => 'b-yellow',
                    'ditolak' => 'b-red',
                    default => ''
                };
            @endphp
            <tr>
                <td>{{ $v->created_at->format('d/m/Y H:i') }}</td>
                <td><b>{{ $v->code }}</b></td>
                <td>{{ $v->guest_name }}</td>
                <td>{{ $v->guest_institution }}</td>
                <td>{{ $v->department?->name ?? '-' }}</td>
                <td>{{ $v->employee?->name ?? '-' }}</td>
                <td>{{ $v->purpose }}</td>
                <td>
                    <span class="badge {{ $badge }}">{{ strtoupper($v->status) }}</span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align:center; color:#666;">Tidak ada data.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="footer">
        {{ $appSetting->footer_text ?? ('© ' . now()->year) }}
    </div>
</body>
</html>
