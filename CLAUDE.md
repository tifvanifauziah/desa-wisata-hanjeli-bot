# CLAUDE.md — Finjeli Hub

## 1. Ringkasan Proyek
- Nama aplikasi: Finjeli Hub; studi kasus: Desa Wisata Hanjeli; tim: SIAga 5.
- Platform web untuk pengelolaan operasional wisata, transaksi, serta monitoring dan evaluasi SDGs.
- Fitur utama: dashboard; manajemen user; master data wisata dan SDGs; jadwal kunjungan dan wisatawan; pemesanan, pembayaran, pembagian pendapatan; pengukuran dan prediksi SDGs.
- PRD: [`PRD_Finjeli_Hub.md`](./PRD_Finjeli_Hub.md). Aturan eksplisit PRD harus dibedakan dari perilaku kode dan kebutuhan yang belum ditetapkan.

## 2. Teknologi dan Versi
### Versi yang dipersyaratkan
- PHP: `^8.3`; Laravel: `^13.0`; Filament: `~5.0` menurut `composer.json`.

### Versi aktual pada dependency lock
- Laravel: `13.43.0`; Filament: `5.11.4` menurut `composer.lock`.
- PHP CLI yang terdeteksi pada audit: `8.1.6`, belum memenuhi syarat PHP `^8.3`. Jalankan Composer/Artisan dengan PHP 8.3 atau lebih baru.
- Frontend menggunakan Blade, JavaScript, CSS, Vite, dan Tailwind CSS sesuai dependency dan konfigurasi proyek.

### Database
- `.env` aktif saat audit memakai `DB_CONNECTION=mysql`; jangan menampilkan atau menyalin nilai rahasia `.env`.
- `config/database.php` menyediakan driver MySQL dan MariaDB (juga driver lain). Ini tidak membuktikan versi server database.
- PRD menyebut MySQL pada §6 dan MariaDB pada §7.1; ini perbedaan dalam PRD. Konfigurasi aktif saat ini adalah MySQL. Konfirmasikan target jika kebutuhan database berubah.
- Pengujian memakai SQLite in-memory sesuai `phpunit.xml`, bukan database aplikasi aktif.

## 3. Arsitektur
Aplikasi adalah satu aplikasi Laravel (monolit) dengan fitur yang dikelompokkan terutama melalui Resource Filament dan area kode. Pemetaan berikut mengikuti empat lapisan DPPL secara konseptual; repository belum memisahkan lapisan tersebut secara formal dan belum memiliki repository/DAO khusus.

- **Presentation:** `app/Filament/` (Resources, Pages, Widgets), `resources/views/`, dan `routes/`. Menangani halaman admin, form/tabel, tampilan, serta pemetaan request.
- **Application:** `app/Services/`, `app/Http/Controllers/`, dan `app/Observers/`; sebagian orkestrasi proses juga berada di Filament Pages/Actions.
- **Domain:** entitas bisnis direpresentasikan oleh model di `app/Models/`. Model memakai Eloquent dan dapat berisi relasi, event, atau perilaku; ini bukan lapisan domain murni yang terpisah.
- **Data Access:** query Eloquent pada model/service/controller, migration di `database/migrations/`, serta konfigurasi koneksi di `config/database.php`. Tidak ada abstraksi repository/DAO formal.

Jangan memindahkan atau membuat lapisan baru hanya demi nama arsitektur tanpa kebutuhan dan persetujuan. Pertahankan pola yang benar-benar digunakan dan jaga batas tanggung jawab saat mengubah fitur.

## 4. Aturan Bisnis Eksplisit dari PRD
Rujukan: `PRD_Finjeli_Hub.md`, khususnya §§2–3, §6, dan §7.
- Admin terdaftar yang berhasil login mengelola fitur aplikasi.
- Sistem mengelola jadwal kunjungan dan wisatawan; tabel jadwal menyimpan jadwal dan kuota.
- Sistem mengelola pemesanan paket wisata, pembayaran, layanan tambahan, serta pembagian pendapatan.
- Struktur data menghubungkan pemesanan dengan wisatawan, paket wisata, dan jadwal; rincian pembagian pendapatan dikaitkan dengan pemesanan, layanan, dan pihak penerima.
- Pengukuran dan prediksi SDGs tersedia; hasilnya bergantung pada data yang dimasukkan ke sistem.
- PRD tidak menetapkan rumus pembagian pendapatan atau metode prediksi tertentu. Jangan membuat atau mengubah rumus atas dasar asumsi.

## 5. PRD, Implementasi Saat Ini, dan Hal yang Belum Ditetapkan
Jangan menyamakan perilaku yang ditemukan di kode dengan aturan bisnis yang telah disetujui. Jika PRD tidak menjelaskan suatu ketentuan, periksa implementasi dan dokumentasi; tandai sumbernya dan minta klarifikasi bila perubahan memengaruhi hasil bisnis.

- **Perilaku kode saat ini (bukan aturan rinci yang tertulis di PRD):** alur pembuatan pemesanan memeriksa jadwal/kuota untuk durasi paket dan menghitung harga paket dari harga paket × jumlah wisatawan, lalu menambahkan subtotal layanan. Rujukan: `app/Filament/Resources/Pemesanans/Pages/CreatePemesanan.php` dan `app/Models/Pemesanan.php`.
- **Perilaku kode saat ini (bukan rumus PRD):** form pembagian meminta nominal per pihak penerima dan memvalidasi total alokasi terhadap pendapatan terverifikasi; kode tersebut tidak menetapkan persentase pembagian. Rujukan: `app/Filament/Resources/PembagianPendapatans/Pages/CreatePembagianPendapatan.php`.
- Pengukuran dan prediksi memiliki implementasi di `app/Services/`; PRD tidak menentukan rumus atau metode rinci. Jangan mengubah metode yang ada tanpa persetujuan.
- PRD belum menetapkan secara rinci alur/status pemesanan dan verifikasi pembayaran, syarat kuota per skenario, tarif/rumus pembayaran, persentase atau rumus pembagian pendapatan, maupun metode, horizon, dan validasi prediksi. Jangan mengarang ketentuan tersebut.

## 6. Batasan PRD — Di Luar Cakupan Versi Awal
Menurut `PRD_Finjeli_Hub.md` §7.2, jangan mengembangkan hal berikut sebagai bagian versi awal tanpa perubahan ruang lingkup yang disetujui:
1. Integrasi pembayaran otomatis menggunakan payment gateway.
2. Integrasi pemesanan dengan platform wisata pihak ketiga.
3. Aplikasi mobile khusus Android dan iOS.
4. Pengelolaan transaksi keuangan di luar aktivitas Desa Wisata Hanjeli.
5. Pengiriman laporan otomatis ke instansi eksternal.

## 7. Perintah Proyek
Gunakan PHP 8.3 atau lebih baru untuk perintah Composer/Artisan.
- Development: `composer run dev` (server Laravel, queue listener, Pail, dan Vite).
- Build asset: `npm run build`.
- Test: `composer run test` (menjalankan `config:clear` lalu `php artisan test`) atau langsung `php artisan test`.
- Suite test didefinisikan di `phpunit.xml`; cek hasil aktual karena test yang tersedia masih berupa example test.
- `composer run setup` menjalankan migration dengan `--force`; periksa koneksi dan target database sebelum menjalankannya.

## 8. Kaidah Pengembangan dan Larangan untuk AI
- Periksa kode, migration, relasi model, dokumentasi, dan test terkait sebelum mengubah fitur.
- Ikuti dependency dan pola yang benar-benar ada. Jangan memakai sintaks Filament v3 untuk proyek yang saat ini terkunci pada Filament v5.
- Jangan mengubah versi framework/dependency, nama tabel/kolom/model/route/relasi, atau struktur database tanpa alasan dan persetujuan.
- Jangan menjalankan `migrate:fresh`, `db:wipe`, truncate, atau tindakan penghapusan data tanpa persetujuan eksplisit.
- Jangan mengarang aturan bisnis, status, rumus harga, pembagian pendapatan, atau metode prediksi. Jangan mengubah alur status yang sudah diterapkan tanpa persetujuan.
- Jangan memasukkan rahasia dari `.env` ke kode, output, dokumentasi, atau commit.
- Jangan memperluas ruang lingkup atau mengubah desain/fitur yang tidak terkait.
- Jalankan pemeriksaan paling relevan setelah perubahan; jangan menyatakan test/build berhasil jika tidak dijalankan atau gagal.
- Jelaskan singkat file yang diubah dan alasannya.