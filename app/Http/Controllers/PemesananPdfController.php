<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class PemesananPdfController extends Controller
{
    // DOWNLOAD PDF SATU PEMESANAN
    public function show($id)
    {
        $pemesanan = Pemesanan::with([
            'wisatawan',
            'jadwalKunjungan',
            'paketWisata',
            'pembayaran',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.pemesanan', [
            'pemesanans' => collect([$pemesanan]),
            'judul' => 'Laporan Pemesanan',
        ])->setPaper('a4', 'portrait');

        return $pdf->download(
            'Pemesanan-' . $pemesanan->id_pemesanan . '.pdf'
        );
    }

    // DOWNLOAD SEMUA PEMESANAN ATAU BERDASARKAN FILTER
    public function all(Request $request)
    {
        $query = Pemesanan::with([
            'wisatawan',
            'jadwalKunjungan',
            'paketWisata',
            'pembayaran',
        ]);

        // FILTER BULAN
        $bulan = $request->query('bulan');

        if ($bulan) {
            $query->whereMonth('tanggal_pesan', $bulan);
        }

        // FILTER TAHUN
        $tahun = $request->query('tahun');

        if ($tahun) {
            $query->whereYear('tanggal_pesan', $tahun);
        }

        // FILTER STATUS PEMESANAN
        $statusPemesanan = $request->query('status_pemesanan');

        if ($statusPemesanan) {
            $query->where(
                'status_pemesanan',
                $statusPemesanan
            );
        }

        // FILTER STATUS KUNJUNGAN
        $statusKunjungan = $request->query('status_kunjungan');

        if ($statusKunjungan === 'Belum Terlaksana') {
            $query
                ->where('status_pemesanan', 'Selesai')
                ->where(function (Builder $query) {
                    $query
                        ->whereNull('status_kunjungan')
                        ->orWhere(
                            'status_kunjungan',
                            'Belum Terlaksana'
                        );
                });
        } elseif ($statusKunjungan === 'Terlaksana') {
            $query
                ->where('status_pemesanan', 'Selesai')
                ->where(
                    'status_kunjungan',
                    'Terlaksana'
                );
        }

        // AMBIL DATA
        $pemesanans = $query
            ->orderBy('tanggal_pesan')
            ->orderBy('id_pemesanan')
            ->get();

        // JIKA DATA KOSONG
        if ($pemesanans->isEmpty()) {
            abort(404, 'Tidak ada data pemesanan sesuai filter.');
        }

        // GENERATE PDF
        $pdf = Pdf::loadView('pdf.pemesanan', [
            'pemesanans' => $pemesanans,
            'judul' => 'Laporan Pemesanan',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Pemesanan.pdf');
    }
}
