<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PembayaranPdfController extends Controller
{
    // DOWNLOAD PDF SATU PEMBAYARAN
    public function show($id)
    {
        $pembayaran = Pembayaran::with([
            'pemesanan.wisatawan',
            'pemesanan.jadwalKunjungan',
            'pemesanan.paketWisata',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.pembayaran', [
            'pembayarans' => collect([$pembayaran]),
            'judul' => 'Laporan Pembayaran',
        ])->setPaper('a4', 'portrait');

        return $pdf->download(
            'Pembayaran-' . $pembayaran->id_pembayaran . '.pdf'
        );
    }

    // DOWNLOAD SEMUA PDF ATAU BERDASARKAN FILTER
    public function all(Request $request)
    {
        $query = Pembayaran::with([
            'pemesanan.wisatawan',
            'pemesanan.jadwalKunjungan',
            'pemesanan.paketWisata',
        ]);

        $bulan = $request->query('bulan');
        $tahun = $request->query('tahun');

        if ($bulan) {
            $query->whereMonth('tanggal_bayar', $bulan);
        }

        if ($tahun) {
            $query->whereYear('tanggal_bayar', $tahun);
        }

        $pembayarans = $query
            ->orderBy('tanggal_bayar')
            ->orderBy('id_pembayaran')
            ->get();

        if ($pembayarans->isEmpty()) {
            abort(404, 'Tidak ada data pembayaran.');
        }

        $pdf = Pdf::loadView('pdf.pembayaran', [
            'pembayarans' => $pembayarans,
            'judul' => 'Laporan Pembayaran',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Pembayaran.pdf');
    }
}
