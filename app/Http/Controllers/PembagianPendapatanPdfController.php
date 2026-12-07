<?php

namespace App\Http\Controllers;

use App\Models\PembagianPendapatan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PembagianPendapatanPdfController extends Controller
{
    /**
     * Mengambil satu laporan berdasarkan ID Pembagian.
     * Nomor tampilan mengikuti nomor urut dari Filament.
     */
    public function show(Request $request, $id)
    {
        $laporan = PembagianPendapatan::with([
            'detailPembagianPendapatan.pemesanan.wisatawan',
            'detailPembagianPendapatan.pemesanan.pembayaran',
            'detailPembagianPendapatan.pemesanan.jadwalKunjungan',
            'detailPembagianPendapatan.pemesanan.paketWisata',
        ])->findOrFail($id);

        // Mengambil nomor urut yang dikirim dari tombol Filament
        $nomorPembagian = (int) $request->query('nomor', 1);

        $pdf = Pdf::loadView('pdf.pembagian-pendapatan', [
            'laporans' => collect([$laporan]),
            'judul' => 'Laporan Pembagian Pendapatan',
            'nomorAwal' => $nomorPembagian,
        ])->setPaper('a4', 'portrait');

        return $pdf->download(
            'Pembagian-Pendapatan-' . $nomorPembagian . '.pdf'
        );
    }

    /**
     * Mengambil semua laporan berdasarkan filter bulan dan tahun.
     * Jika tidak ada filter, semua laporan ditampilkan.
     */
    public function all(Request $request)
    {
        $query = PembagianPendapatan::with([
            'detailPembagianPendapatan.pemesanan.wisatawan',
            'detailPembagianPendapatan.pemesanan.pembayaran',
            'detailPembagianPendapatan.pemesanan.jadwalKunjungan',
            'detailPembagianPendapatan.pemesanan.paketWisata',
        ]);

        $bulan = $request->query('bulan');
        $tahun = $request->query('tahun');

        if ($bulan && $tahun) {
            $query->where('periode', $tahun . '-' . $bulan);
        } elseif ($tahun) {
            $query->where('periode', 'like', $tahun . '-%');
        } elseif ($bulan) {
            $query->where('periode', 'like', '%-' . $bulan);
        }

        $laporans = $query
            ->orderBy('periode')
            ->orderBy('id_pembagian')
            ->get();

        if ($laporans->isEmpty()) {
            abort(404, 'Tidak ada laporan pembagian pendapatan.');
        }

        $pdf = Pdf::loadView('pdf.pembagian-pendapatan', [
            'laporans' => $laporans,
            'judul' => 'Laporan Pembagian Pendapatan',
            'nomorAwal' => 1,
        ])->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan-Pembagian-Pendapatan.pdf'
        );
    }
}
