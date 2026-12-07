<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TelegramBotController;
use App\Http\Controllers\PembagianPendapatanPdfController;
use App\Http\Controllers\PembayaranPdfController;
use App\Http\Controllers\PemesananPdfController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/telegram/webhook', [TelegramBotController::class, 'webhook']);

// ROUTE PDF
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // ==========================================
    // PDF PEMBAGIAN PENDAPATAN
    // ==========================================

    Route::get(
        '/pembagian-pendapatan/{id}/pdf',
        [PembagianPendapatanPdfController::class, 'show']
    )->name('pembagian-pendapatan.pdf');

    Route::get(
        '/pembagian-pendapatan/pdf/semua',
        [PembagianPendapatanPdfController::class, 'all']
    )->name('pembagian-pendapatan.pdf.all');


    // ==========================================
    // PDF PEMBAYARAN
    // ==========================================

    Route::get(
        '/pembayaran/{id}/pdf',
        [PembayaranPdfController::class, 'show']
    )->name('pembayaran.pdf');

    Route::get(
        '/pembayaran/pdf/semua',
        [PembayaranPdfController::class, 'all']
    )->name('pembayaran.pdf.all');


    // ==========================================
    // PDF PEMESANAN
    // ==========================================

    // Download satu pemesanan
    Route::get(
        '/pemesanan/{id}/pdf',
        [PemesananPdfController::class, 'show']
    )->name('pemesanan.pdf');

    // Download semua pemesanan atau berdasarkan filter periode
    Route::get(
        '/pemesanan/pdf/semua',
        [PemesananPdfController::class, 'all']
    )->name('pemesanan.pdf.all');

});
