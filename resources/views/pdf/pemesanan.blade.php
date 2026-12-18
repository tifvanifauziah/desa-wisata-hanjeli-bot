
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan Pemesanan' }}</title>

    <style>
        @page {
            margin: 30px 25px;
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
            padding: 8px 4px;
            text-align: center;
            font-size: 7px;
        }

        table.data td {
            border: 1px solid #dce5df;
            padding: 7px 4px;
            font-size: 7px;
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
            font-weight: bold;
        }

        .waiting {
            color: #b7791f;
            font-weight: bold;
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
    $totalPemesanan = $pemesanans->sum('total_biaya');
    $jumlahPemesanan = $pemesanans->count();

    $jumlahSelesai = $pemesanans
        ->where('status_pemesanan', 'Selesai')
        ->count();

    $jumlahMenunggu = $pemesanans
        ->where('status_pemesanan', 'Menunggu Pembayaran')
        ->count();

    $jumlahDibatalkan = $pemesanans
        ->where('status_pemesanan', 'Dibatalkan')
        ->count();

    $jumlahTerlaksana = $pemesanans
        ->where('status_pemesanan', 'Selesai')
        ->where('status_kunjungan', 'Terlaksana')
        ->count();

    $jumlahBelumTerlaksana = $pemesanans
        ->filter(fn ($item) =>
            $item->status_pemesanan === 'Selesai'
            && in_array(
                $item->status_kunjungan,
                [null, 'Belum Terlaksana'],
                true
            )
        )
        ->count();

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
                <strong style="color: #176B50;">LAPORAN PEMESANAN</strong>
            </td>
        </tr>
    </table>
</div>

<div class="report-title">
    <h2>{{ $judul ?? 'Laporan Pemesanan' }}</h2>
    <p>Dokumen rekapitulasi data pemesanan wisatawan</p>
</div>

<table class="summary">
    <tr>
        <td>
            <div class="summary-label">Total Pemesanan</div>
            <div class="summary-value">{{ $jumlahPemesanan }}</div>
        </td>
        <td>
            <div class="summary-label">Total Biaya Pemesanan</div>
            <div class="summary-value" style="font-size: 12px;">
                Rp {{ number_format($totalPemesanan, 0, ',', '.') }}
            </div>
        </td>
        <td>
            <div class="summary-label">Pemesanan Selesai</div>
            <div class="summary-value">{{ $jumlahSelesai }}</div>
        </td>
    </tr>
</table>

<div class="section-title">Ringkasan Status Pemesanan</div>

<table class="data" style="margin-bottom: 18px;">
    <thead>
        <tr>
            <th>Menunggu Pembayaran</th>
            <th>Selesai</th>
            <th>Dibatalkan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="center">{{ $jumlahMenunggu }}</td>
            <td class="center">{{ $jumlahSelesai }}</td>
            <td class="center">{{ $jumlahDibatalkan }}</td>
        </tr>
    </tbody>
</table>

<div class="section-title">Ringkasan Status Kunjungan</div>

<table class="data" style="margin-bottom: 18px;">
    <thead>
        <tr>
            <th>Belum Terlaksana</th>
            <th>Terlaksana</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="center">{{ $jumlahBelumTerlaksana }}</td>
            <td class="center">{{ $jumlahTerlaksana }}</td>
        </tr>
    </tbody>
</table>

<div class="section-title">Detail Data Pemesanan</div>

<table class="data">
    <thead>
        <tr>
            <th width="4%">No.</th>
            <th width="6%">ID</th>
            <th width="12%">Nama Wisatawan</th>
            <th width="10%">Rombongan</th>
            <th width="9%">Tgl. Pesan</th>
            <th width="9%">Tgl. Kunjungan</th>
            <th width="10%">Paket Wisata</th>
            <th width="5%">Jumlah</th>
            <th width="11%">Total Biaya</th>
            <th width="12%">Status Pemesanan</th>
            <th width="12%">Status Kunjungan</th>
        </tr>
    </thead>

    <tbody>
        @foreach($pemesanans as $index => $pemesanan)
            <tr>
                <td class="center">{{ $index + 1 }}</td>

                <td class="center">
                    {{ $pemesanan->id_pemesanan }}
                </td>

                <td>
                    {{ $pemesanan->wisatawan?->nama ?? '-' }}
                </td>

                <td>
                    {{ $pemesanan->nama_rombongan ?? '-' }}
                </td>

                <td class="center nowrap">
                    @if($pemesanan->tanggal_pesan)
                        {{ \Carbon\Carbon::parse($pemesanan->tanggal_pesan)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </td>

                <td class="center nowrap">
                    @if($pemesanan->jadwalKunjungan?->tanggal)
                        {{ \Carbon\Carbon::parse($pemesanan->jadwalKunjungan->tanggal)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </td>

                <td>
                    {{ $pemesanan->paketWisata?->nama_paket ?? '-' }}
                </td>

                <td class="center">
                    {{ $pemesanan->jumlah_wisatawan }}
                </td>

                <td class="right nowrap">
                    Rp {{ number_format($pemesanan->total_biaya ?? 0, 0, ',', '.') }}
                </td>

                {{-- STATUS PEMESANAN --}}
                <td class="center">
                    @if($pemesanan->status_pemesanan === 'Dibatalkan')
                        <span class="rejected">Dibatalkan</span>
                    @elseif($pemesanan->status_pemesanan === 'Selesai')
                        <span class="status">Selesai</span>
                    @else
                        <span class="waiting">
                            {{ $pemesanan->status_pemesanan ?? '-' }}
                        </span>
                    @endif
                </td>

                {{-- STATUS KUNJUNGAN --}}
                <td class="center">
                    @if($pemesanan->status_pemesanan !== 'Selesai')
                        -
                    @elseif(
                        $pemesanan->status_kunjungan === 'Terlaksana'
                    )
                        <span class="status">Terlaksana</span>
                    @else
                        <span class="waiting">Belum Terlaksana</span>
                    @endif
                </td>
            </tr>
        @endforeach

        <tr class="total-row">
            <td colspan="8" class="right">
                TOTAL BIAYA PEMESANAN
            </td>
            <td class="right nowrap">
                Rp {{ number_format($totalPemesanan, 0, ',', '.') }}
            </td>
            <td></td>
            <td></td>
        </tr>
    </tbody>
</table>

<div class="note">
    <strong>Catatan:</strong>
    Laporan ini dibuat secara otomatis melalui Finjeli Hub.
    Data pemesanan ditampilkan berdasarkan transaksi yang tercatat
    di dalam sistem. Status kunjungan hanya berlaku untuk pemesanan
    yang telah selesai.
</div>

<div class="footer">
    Finjeli Hub &mdash; Dokumen Laporan Pemesanan
    <br>
    Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
</div>

</body>
</html>
