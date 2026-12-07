
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #26372d;
            background: #ffffff;
            font-size: 12px;
        }

        .ticket {
            border: 2px solid #244c38;
            border-radius: 12px;
            overflow: hidden;
        }

        .header {
            background: #244c38;
            color: white;
            padding: 24px;
            text-align: center;
        }

        .brand {
            color: #e6d4a2;
            font-size: 12px;
            letter-spacing: 3px;
        }

        .header h1 {
            font-size: 25px;
            margin: 12px 0 5px;
        }

        .header p {
            color: #e6d4a2;
            letter-spacing: 2px;
            font-size: 10px;
        }

        .content {
            padding: 24px;
        }

        .booking {
            background: #f0f4ee;
            padding: 15px;
            text-align: center;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .booking small {
            color: #637669;
        }

        .booking h2 {
            color: #244c38;
            font-size: 23px;
            margin: 7px 0;
        }

        .section-title {
            color: #244c38;
            font-size: 12px;
            font-weight: bold;
            border-bottom: 1px solid #d8e1d8;
            padding-bottom: 7px;
            margin-top: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 9px 5px;
            border-bottom: 1px solid #edf0ed;
        }

        td:first-child {
            color: #718075;
            width: 42%;
        }

        td:last-child {
            font-weight: bold;
        }

        .total {
            color: #244c38;
            font-size: 17px;
        }

        .qr {
            text-align: center;
            padding: 20px;
            background: #f6f8f4;
            margin-top: 20px;
        }

        .qr img {
            width: 125px;
            height: 125px;
        }

        .footer {
            background: #244c38;
            color: #ffffff;
            text-align: center;
            padding: 15px;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            background: #e4f2e7;
            color: #24643b;
            padding: 7px 14px;
            border-radius: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="ticket">

    <div class="header">
        <div class="brand">DESA WISATA HANJELI</div>
        <h1>E-TICKET</h1>
        <p>OFFICIAL ADMISSION PASS</p>
    </div>

    <div class="content">

        <div class="booking">
            <small>KODE PEMESANAN</small>
            <h2>#{{ $pemesanan->id_pemesanan }}</h2>
            <span class="status">✓ TERKONFIRMASI</span>
        </div>

        <div class="section-title">INFORMASI WISATAWAN</div>

        <table>
            <tr>
                <td>Nama Pemesan</td>
                <td>{{ $pemesanan->wisatawan->nama }}</td>
            </tr>
            <tr>
                <td>Nama Rombongan</td>
                <td>{{ $pemesanan->nama_rombongan }}</td>
            </tr>
            <tr>
                <td>Jumlah Peserta</td>
                <td>{{ $pemesanan->jumlah_wisatawan }} Orang</td>
            </tr>
        </table>

        <div class="section-title">DETAIL PERJALANAN</div>

        <table>
            <tr>
                <td>Paket Wisata</td>
                <td>{{ $pemesanan->paketWisata->nama_paket }}</td>
            </tr>
            <tr>
                <td>Tanggal Kunjungan</td>
                <td>{{ $pemesanan->jadwalKunjungan->tanggal->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Tanggal Pemesanan</td>
                <td>{{ $pemesanan->tanggal_pesan->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Total Pembayaran</td>
                <td class="total">
                    Rp {{ number_format((float) $pemesanan->total_biaya, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        <div class="section-title">VALIDASI TIKET</div>

        <div class="qr">
            <img src="data:image/svg+xml;base64,{{ base64_encode($qrCode) }}">
            <p><strong>#{{ $pemesanan->id_pemesanan }}</strong></p>
            <small>Tunjukkan E-Ticket ini kepada petugas saat kedatangan.</small>
        </div>

    </div>

    <div class="footer">
        TERIMA KASIH TELAH MEMILIH DESA WISATA HANJELI<br>
        Nikmati pengalaman wisata edukasi bersama kami.
    </div>

</div>

</body>
</html>
