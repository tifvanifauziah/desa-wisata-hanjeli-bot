
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>

    <style>
        @page {
            margin: 35px 35px 55px 35px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #26352f;
            background: #ffffff;
            line-height: 1.5;
        }

        .report {
            page-break-after: always;
        }

        .report:last-child {
            page-break-after: auto;
        }

        /* HEADER */
        .header {
            width: 100%;
            border-bottom: 3px solid #16845b;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-cell {
            width: 85px;
            vertical-align: middle;
        }

        .logo {
            max-width: 75px;
            max-height: 75px;
        }

        .brand-cell {
            vertical-align: middle;
            padding-left: 10px;
        }

        .brand-name {
            font-size: 21px;
            font-weight: bold;
            color: #126b4b;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 9px;
            color: #66766e;
            margin-top: 2px;
        }

        .report-label {
            text-align: right;
            vertical-align: middle;
        }

        .report-label .label {
            display: inline-block;
            background: #e7f5ed;
            color: #126b4b;
            padding: 6px 10px;
            font-size: 8px;
            font-weight: bold;
        }

        .report-label .period {
            font-size: 10px;
            font-weight: bold;
            color: #26352f;
            margin-top: 7px;
        }

        /* TITLE */
        .title-section {
            margin-bottom: 18px;
        }

        .title-section h1 {
            font-size: 17px;
            color: #183f31;
            margin: 0;
        }

        .title-section p {
            color: #7b8982;
            font-size: 9px;
            margin: 4px 0 0;
        }

        .accent-line {
            width: 45px;
            height: 3px;
            background: #e3b64b;
            margin-top: 8px;
        }

        /* SECTION */
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #176b4d;
            margin: 20px 0 9px;
        }

        .section-title span {
            color: #9ba9a1;
            font-size: 8px;
            font-weight: normal;
        }

        /* SUMMARY CARDS */
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px 0;
            margin-left: -7px;
            margin-bottom: 15px;
        }

        .summary-card {
            border: 1px solid #dce9e1;
            background: #f5faf7;
            padding: 11px 10px;
            vertical-align: top;
            width: 33.33%;
        }

        .summary-label {
            font-size: 8px;
            color: #75877d;
            font-weight: bold;
            text-transform: uppercase;
        }

        .summary-value {
            font-size: 12px;
            font-weight: bold;
            color: #176b4d;
            margin-top: 5px;
        }

        .summary-value.total-value {
            font-size: 13px;
            color: #126b4b;
        }

        /* INFORMATION */
        .info-box {
            border: 1px solid #e1e9e4;
            padding: 12px 14px;
            background: #ffffff;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 5px 4px;
            vertical-align: top;
        }

        .info-label {
            width: 145px;
            color: #718078;
        }

        .info-separator {
            width: 15px;
            text-align: center;
            color: #9ba9a1;
        }

        .info-value {
            font-weight: bold;
            color: #35463d;
        }

        /* DETAIL TABLE */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .detail-table thead {
            display: table-header-group;
        }

        .detail-table tr {
            page-break-inside: avoid;
        }

        .detail-table th {
            background: #176b4d;
            color: #ffffff;
            padding: 10px 6px;
            text-align: center;
            font-size: 8px;
            border: 1px solid #176b4d;
        }

        .detail-table td {
            border: 1px solid #e0e8e3;
            padding: 8px 6px;
            vertical-align: top;
            color: #435249;
        }

        .detail-table tbody tr:nth-child(even) {
            background: #f3f8f5;
        }

        .detail-table tbody tr:nth-child(odd) {
            background: #ffffff;
        }

        .number {
            text-align: center;
            color: #718078;
        }

        .booking-id {
            font-weight: bold;
            color: #176b4d;
            text-align: center;
        }

        .person-name {
            font-weight: bold;
            color: #35463d;
        }

        .secondary-text {
            font-size: 8px;
            color: #89968f;
            margin-top: 3px;
        }

        .nominal {
            text-align: right;
            font-weight: bold;
            color: #176b4d;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #89968f;
        }

        /* REKAP PIHAK PENERIMA */
        .rekap-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .rekap-table thead {
            display: table-header-group;
        }

        .rekap-table tr {
            page-break-inside: avoid;
        }

        .rekap-table th {
            background: #176b4d;
            color: #ffffff;
            padding: 9px 8px;
            text-align: center;
            font-size: 8px;
            border: 1px solid #176b4d;
        }

        .rekap-table td {
            border: 1px solid #e0e8e3;
            padding: 8px;
            color: #435249;
        }

        .rekap-table tbody tr:nth-child(even) {
            background: #f3f8f5;
        }

        .rekap-table tbody tr:nth-child(odd) {
            background: #ffffff;
        }

        .rekap-table .rekap-total td {
            background: #eaf5ee;
            font-weight: bold;
            color: #176b4d;
        }

        .rekap-table .rekap-nominal {
            text-align: right;
            font-weight: bold;
            color: #176b4d;
            white-space: nowrap;
        }

        /* RINGKASAN ALOKASI PENDAPATAN */
        .allocation-box {
            width: 100%;
            border: 1px solid #dce9e1;
            border-radius: 8px;
            margin-top: 18px;
            background: #ffffff;
        }

        .allocation-header {
            padding: 12px 14px;
            border-bottom: 1px solid #e0e8e3;
        }

        .allocation-title {
            font-size: 11px;
            font-weight: bold;
            color: #26352f;
        }

        .allocation-description {
            font-size: 9px;
            color: #89968f;
            margin-top: 3px;
        }

        .allocation-content {
            width: 100%;
            border-collapse: collapse;
        }

        .allocation-content td {
            width: 50%;
            padding: 12px 14px;
            vertical-align: top;
        }

        .allocation-label {
            font-size: 9px;
            color: #26352f;
            margin-bottom: 7px;
        }

        .allocation-value {
            font-size: 11px;
            color: #26352f;
            font-weight: normal;
        }

        /* TOTAL */
        .total-wrapper {
            margin-top: 15px;
            width: 100%;
        }

        .total-table {
            width: 100%;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 12px 14px;
            background: #eaf5ee;
            border: 1px solid #d3e7d9;
        }

        .total-label {
            font-size: 10px;
            font-weight: bold;
            color: #176b4d;
        }

        .total-amount {
            font-size: 14px;
            font-weight: bold;
            text-align: right;
            color: #126b4b;
        }

        /* NOTE */
        .note {
            margin-top: 20px;
            padding: 10px 12px;
            border-left: 3px solid #d9ae43;
            background: #fffaf0;
            color: #7c704f;
            font-size: 8px;
        }

        /* SIGNATURE */
        .signature-wrapper {
            width: 100%;
            margin-top: 30px;
        }

        .signature {
            width: 42%;
            margin-left: 58%;
            text-align: center;
            color: #65746b;
            font-size: 9px;
        }

        .signature-space {
            height: 55px;
        }

        .signature-line {
            border-top: 1px solid #aab8af;
            padding-top: 5px;
            font-weight: bold;
            color: #35463d;
        }

        /* FOOTER */
        .footer {
            position: fixed;
            bottom: -37px;
            left: 0;
            right: 0;
            border-top: 1px solid #dce6df;
            padding-top: 7px;
            color: #89968f;
            font-size: 8px;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-right {
            text-align: right;
        }
    </style>
</head>

<body>

@php
    $logoCandidates = [
        public_path('images/logo - siaga5.png'),
        public_path('images/logo-siaga5.png'),
        public_path('images/logo_siaga5.png'),
        public_path('images/logo - siaga5.jpg'),
        public_path('images/logo-siaga5.jpg'),
        public_path('images/logo_siaga5.jpg'),
        public_path('images/logo - siaga5.jpeg'),
        public_path('images/logo-siaga5.jpeg'),
    ];

    $logoPath = null;

    foreach ($logoCandidates as $candidate) {
        if (file_exists($candidate)) {
            $logoPath = $candidate;
            break;
        }
    }
@endphp

<div class="footer">
    <table class="footer-table">
        <tr>
            <td>SIAga5 HUB | Desa Wisata</td>
            <td class="footer-right">
                Dokumen laporan pembagian pendapatan
                | {{ now()->locale('id')->translatedFormat('d F Y') }}
            </td>
        </tr>
    </table>
</div>

@foreach ($laporans as $index => $laporan)

@php
    $details = $laporan->detailPembagianPendapatan;

    // Total seluruh nominal bagian layanan.
    $totalRincian = $details->sum('nominal_bagian');

    // Rekap nominal berdasarkan ID pihak penerima.
    $rekapPenerima = $details
        ->groupBy('id_pihak_penerima')
        ->map(function ($items) {
            return [
                'nama_pihak_penerima' => $items->first()->nama_pihak_penerima ?? '-',
                'total_diterima' => $items->sum('nominal_bagian'),
            ];
        });

    $totalDiterimaPenerima = $rekapPenerima->sum('total_diterima');

    // Perhitungan alokasi pendapatan.
    $totalPendapatan = (float) $laporan->total_pendapatan;
    $totalAlokasi = (float) $totalRincian;
    $sisaAlokasi = $totalPendapatan - $totalAlokasi;

    // Nomor urut mengikuti nomor yang dikirim Controller.
    $nomorPembagian = ($nomorAwal ?? 1) + $index;

    $periodeFormatted = $laporan->periode
        ? \Carbon\Carbon::createFromFormat('Y-m', $laporan->periode)
            ->locale('id')->translatedFormat('F Y')
        : '-';

    $tanggalFormatted = $laporan->tanggal_perhitungan
        ? $laporan->tanggal_perhitungan
            ->locale('id')->translatedFormat('d F Y')
        : '-';
@endphp

<div class="report">

    <!-- HEADER -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    @if ($logoPath)
                        <img src="{{ $logoPath }}" class="logo" alt="Logo SIAGa5">
                    @endif
                </td>

                <td class="brand-cell">
                    <div class="brand-name">SIAga5 HUB</div>
                    <div class="brand-subtitle">
                        Sistem Informasi Administrasi dan Pengelolaan
                        Desa Wisata
                    </div>
                </td>

                <td class="report-label">
                    <div class="label">LAPORAN KEUANGAN</div>
                    <div class="period">{{ $periodeFormatted }}</div>
                </td>
            </tr>
        </table>
    </div>

    <!-- TITLE -->
    <div class="title-section">
        <h1>Laporan Pembagian Pendapatan</h1>
        <p>
            Rincian pengelolaan dan distribusi pendapatan
            Desa Wisata
        </p>
        <div class="accent-line"></div>
    </div>

    <!-- SUMMARY -->
    <div class="section-title">
        Ringkasan Laporan
        <span>/ Financial Summary</span>
    </div>

    <table class="summary-table">
        <tr>
            <td class="summary-card">
                <div class="summary-label">ID Pembagian</div>
                <div class="summary-value">
                    #{{ $nomorPembagian }}
                </div>
            </td>

            <td class="summary-card">
                <div class="summary-label">Jumlah Rincian</div>
                <div class="summary-value">
                    {{ $details->count() }} Data
                </div>
            </td>

            <td class="summary-card">
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value total-value">
                    Rp {{ number_format(
                        (float) $laporan->total_pendapatan,
                        0,
                        ',',
                        '.'
                    ) }}
                </div>
            </td>
        </tr>
    </table>

    <!-- INFORMATION -->
    <div class="section-title">
        Informasi Pembagian Pendapatan
    </div>

    <div class="info-box">
        <table class="info-table">
            <tr>
                <td class="info-label">ID Pembagian</td>
                <td class="info-separator">:</td>
                <td class="info-value">
                    {{ $nomorPembagian }}
                </td>
            </tr>

            <tr>
                <td class="info-label">Periode Laporan</td>
                <td class="info-separator">:</td>
                <td class="info-value">
                    {{ $periodeFormatted }}
                </td>
            </tr>

            <tr>
                <td class="info-label">Tanggal Perhitungan</td>
                <td class="info-separator">:</td>
                <td class="info-value">
                    {{ $tanggalFormatted }}
                </td>
            </tr>

            <tr>
                <td class="info-label">Total Pendapatan</td>
                <td class="info-separator">:</td>
                <td class="info-value">
                    Rp {{ number_format(
                        (float) $laporan->total_pendapatan,
                        0,
                        ',',
                        '.'
                    ) }}
                </td>
            </tr>
        </table>
    </div>

    <!-- RINGKASAN ALOKASI PENDAPATAN -->
    <div class="allocation-box">

        <div class="allocation-header">
            <div class="allocation-title">
                Ringkasan Alokasi Pendapatan
            </div>

            <div class="allocation-description">
                Nilai alokasi dan sisa pendapatan diperbarui berdasarkan nominal layanan.
            </div>
        </div>

        <table class="allocation-content">
            <tr>
                <td>
                    <div class="allocation-label">
                        Total Alokasi
                    </div>

                    <div class="allocation-value">
                        Rp {{ number_format(
                            $totalAlokasi,
                            0,
                            ',',
                            '.'
                        ) }}
                    </div>
                </td>

                <td>
                    <div class="allocation-label">
                        Sisa Alokasi
                    </div>

                    <div class="allocation-value">
                        Rp {{ number_format(
                            $sisaAlokasi,
                            0,
                            ',',
                            '.'
                        ) }}
                    </div>
                </td>
            </tr>
        </table>

    </div>

    <!-- DETAILS -->
    <div class="section-title">
        Rincian Pembagian Pendapatan
        <span>/ Income Distribution Details</span>
    </div>

    <table class="detail-table">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="12%">ID Pemesanan</th>
                <th width="23%">Wisatawan / Rombongan</th>
                <th width="21%">Layanan</th>
                <th width="20%">Pihak Penerima</th>
                <th width="19%">Nominal Bagian</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($details as $detailIndex => $detail)
                <tr>
                    <td class="number">
                        {{ $detailIndex + 1 }}
                    </td>

                    <td class="booking-id">
                        {{ $detail->id_pemesanan ?? '-' }}
                    </td>

                    <td>
                        @if ($detail->pemesanan)
                            <div class="person-name">
                                {{ $detail->pemesanan->wisatawan?->nama ?? '-' }}
                            </div>

                            @if ($detail->pemesanan->nama_rombongan)
                                <div class="secondary-text">
                                    Rombongan:
                                    {{ $detail->pemesanan->nama_rombongan }}
                                </div>
                            @endif
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ $detail->nama_layanan ?? '-' }}
                    </td>

                    <td>
                        <strong>
                            {{ $detail->nama_pihak_penerima ?? '-' }}
                        </strong>
                    </td>

                    <td class="nominal">
                        Rp {{ number_format(
                            (float) $detail->nominal_bagian,
                            0,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">
                        Belum terdapat rincian pembagian pendapatan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- REKAP PIHAK PENERIMA -->
    <div class="section-title">
        Rekap Pembagian Berdasarkan Pihak Penerima
        <span>/ Recipient Distribution Summary</span>
    </div>

    <table class="rekap-table">
        <thead>
            <tr>
                <th width="10%">No.</th>
                <th width="55%">Pihak Penerima</th>
                <th width="35%">Total Diterima</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($rekapPenerima as $penerima)
                <tr>
                    <td class="number">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        <strong>
                            {{ $penerima['nama_pihak_penerima'] }}
                        </strong>
                    </td>

                    <td class="rekap-nominal">
                        Rp {{ number_format(
                            (float) $penerima['total_diterima'],
                            0,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty">
                        Belum terdapat data pihak penerima.
                    </td>
                </tr>
            @endforelse

            @if ($rekapPenerima->isNotEmpty())
                <tr class="rekap-total">
                    <td colspan="2">
                        TOTAL SELURUH PENERIMA
                    </td>

                    <td class="rekap-nominal">
                        Rp {{ number_format(
                            (float) $totalDiterimaPenerima,
                            0,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- TOTAL -->
    <div class="total-wrapper">
        <table class="total-table">
            <tr>
                <td class="total-label">
                    TOTAL SELURUH PEMBAGIAN
                </td>

                <td class="total-amount">
                    Rp {{ number_format(
                        (float) $totalRincian,
                        0,
                        ',',
                        '.'
                    ) }}
                </td>
            </tr>
        </table>
    </div>

    <!-- NOTE -->
    <div class="note">
        <strong>Catatan:</strong>
        Laporan ini merupakan dokumen rekapitulasi pembagian pendapatan
        berdasarkan data yang tercatat pada sistem SIAGa5 HUB.
        Harap memeriksa kembali rincian nominal dan pihak penerima
        sebelum menggunakan laporan ini sebagai dokumen administrasi.
    </div>

    <!-- SIGNATURE -->
    <div class="signature-wrapper">
        <div class="signature">
            <div>
                Dicetak pada
                {{ now()->locale('id')->translatedFormat('d F Y') }}
            </div>

            <div class="signature-space"></div>

            <div class="signature-line">
                Petugas Keuangan
            </div>
        </div>
    </div>

</div>

@endforeach

</body>
</html>
