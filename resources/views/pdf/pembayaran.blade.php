<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan Pembayaran' }}</title>

    <style>
        @page {
            margin: 30px 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #263238;
        }

        .header {
            border-bottom: 3px solid #176B50;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header-table {
            width: 100%;
        }

        .logo {
            width: 65px;
            height: auto;
        }

        .brand {
            color: #176B50;
            font-size: 19px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 9px;
            color: #64748b;
            margin-top: 4px;
        }

        .report-title {
            text-align: center;
            margin: 20px 0;
        }

        .report-title h2 {
            color: #176B50;
            font-size: 17px;
            margin-bottom: 5px;
        }

        .report-title p {
            color: #64748b;
            font-size: 9px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 7px 0;
        }

        .summary td {
            background: #f0f7f3;
            border: 1px solid #d5e8dc;
            padding: 12px;
            border-radius: 5px;
            width: 33.33%;
        }

        .summary-label {
            color: #64748b;
            font-size: 9px;
        }

        .summary-value {
            color: #176B50;
            font-size: 15px;
            font-weight: bold;
            margin-top: 6px;
        }

        .section-title {
            color: #176B50;
            font-weight: bold;
            font-size: 11px;
            margin: 18px 0 8px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #176B50;
            color: white;
            padding: 9px 6px;
            text-align: center;
            font-size: 8px;
        }

        table.data td {
            border: 1px solid #dce5df;
            padding: 8px 6px;
            font-size: 8px;
            vertical-align: top;
        }

        table.data tr:nth-child(even) {
            background: #f7faf8;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .status {
            font-weight: bold;
            color: #176B50;
        }

        .rejected {
            color: #c0392b;
        }

        .total-row {
            background: #e8f3ec !important;
            font-weight: bold;
            color: #176B50;
        }

        .note {
            margin-top: 18px;
            padding: 10px;
            background: #f8faf9;
            border-left: 3px solid #c5a45d;
            color: #64748b;
            font-size: 8px;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #dce5df;
            padding-top: 8px;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>

<body>

@php
    $totalPembayaran = $pembayarans->sum('nominal');
    $jumlahPembayaran = $pembayarans->count();

    $jumlahDiterima = $pembayarans->where('status_pembayaran', 'diterima')->count();
    $jumlahMenunggu = $pembayarans->where('status_pembayaran', 'menunggu')->count();
    $jumlahDitolak = $pembayarans->where('status_pembayaran', 'ditolak')->count();

    $logoPath = null;

    $logoCandidates = [
        public_path('images/logo - siaga5.png'),
        public_path('images/logo-siaga5.png'),
        public_path('images/logo_siaga5.png'),
        public_path('images/logo-siaga5.jpg'),
        public_path('images/logo_siaga5.jpg'),
    ];

    foreach ($logoCandidates as $candidate) {
        if (file_exists($candidate)) {
            $logoPath = $candidate;
            break;
        }
    }
@endphp

<div class="header">
    <table class="header-table">
        <tr>
            <td width="75">
                @if($logoPath)
                    <img src="{{ $logoPath }}" class="logo">
                @endif
            </td>
            <td>
                <div class="brand">Finjeli Hub</div>
                <div class="subtitle">
                    Sistem Informasi Administrasi dan Pengelolaan Desa Wisata
                </div>
            </td>
            <td align="right" valign="middle">
                <strong style="color: #176B50;">LAPORAN PEMBAYARAN</strong>
            </td>
        </tr>
    </table>
</div>

<div class="report-title">
    <h2>{{ $judul ?? 'Laporan Pembayaran' }}</h2>
    <p>Dokumen rekapitulasi transaksi pembayaran wisatawan</p>
</div>

<table class="summary">
    <tr>
        <td>
            <div class="summary-label">Total Transaksi</div>
            <div class="summary-value">{{ $jumlahPembayaran }}</div>
        </td>
        <td>
            <div class="summary-label">Total Nominal Pembayaran</div>
            <div class="summary-value" style="font-size: 12px;">
                Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
            </div>
        </td>
        <td>
            <div class="summary-label">Pembayaran Diterima</div>
            <div class="summary-value">{{ $jumlahDiterima }}</div>
        </td>
    </tr>
</table>

<div class="section-title">Ringkasan Status Pembayaran</div>

<table class="data" style="margin-bottom: 18px;">
    <thead>
        <tr>
            <th>Menunggu Verifikasi</th>
            <th>Diterima</th>
            <th>Ditolak</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="center">{{ $jumlahMenunggu }}</td>
            <td class="center">{{ $jumlahDiterima }}</td>
            <td class="center">{{ $jumlahDitolak }}</td>
        </tr>
    </tbody>
</table>

<div class="section-title">Detail Data Pembayaran</div>

<table class="data">
    <thead>
        <tr>
            <th width="5%">No.</th>
            <th width="10%">ID Pembayaran</th>
            <th width="10%">ID Pemesanan</th>
            <th width="17%">Nama Wisatawan</th>
            <th width="13%">Tanggal Bayar</th>
            <th width="16%">Nominal</th>
            <th width="12%">Metode</th>
            <th width="17%">Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pembayarans as $index => $pembayaran)
            <tr>
                <td class="center">{{ $index + 1 }}</td>

                <td class="center">
                    {{ $pembayaran->id_pembayaran }}
                </td>

                <td class="center">
                    {{ $pembayaran->id_pemesanan }}
                </td>

                <td>
                    {{ $pembayaran->pemesanan?->wisatawan?->nama ?? '-' }}
                </td>

                <td class="center nowrap">
                    @if($pembayaran->tanggal_bayar)
                        {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </td>

                <td class="right nowrap">
                    Rp {{ number_format($pembayaran->nominal ?? 0, 0, ',', '.') }}
                </td>

                <td class="center">
                    {{ $pembayaran->metode_pembayaran ?? '-' }}
                </td>

                <td class="center">
                    @if($pembayaran->status_pembayaran === 'ditolak')
                        <span class="rejected">Ditolak</span>
                    @elseif($pembayaran->status_pembayaran === 'diterima')
                        <span class="status">Diterima</span>
                    @else
                        {{ ucfirst($pembayaran->status_pembayaran ?? '-') }}
                    @endif
                </td>
            </tr>
        @endforeach

        <tr class="total-row">
            <td colspan="5" class="right">TOTAL PEMBAYARAN</td>
            <td class="right nowrap">
                Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
            </td>
            <td colspan="2"></td>
        </tr>
    </tbody>
</table>

<div class="note">
    <strong>Catatan:</strong>
    Laporan ini dibuat secara otomatis melalui Finjeli Hub.
    Data pembayaran ditampilkan berdasarkan transaksi yang tercatat
    di dalam sistem.
</div>

<div class="footer">
    Finjeli Hub &mdash; Dokumen Laporan Pembayaran
    <br>
    Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
</div>

</body>
</html>