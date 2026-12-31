# PRODUCT REQUIREMENT DOCUMENT (PRD)
# FINJELI HUB

**Nama Produk:** Finjeli Hub  
**Studi Kasus:** Desa Wisata Hanjeli  
**Tim Pengembang:** SIaga 5  
**Platform:** Web  
**Framework:** Laravel dan Filament 3.3.0

---
## 1. Overview & Purpose
### 1.1 Deskripsi Produk
Finjeli Hub merupakan aplikasi berbasis web yang dibuat untuk membantu pengelola Desa Wisata Hanjeli dalam mengelola kegiatan wisata. Melalui aplikasi ini, pengelola dapat mengatur data paket wisata, jadwal kunjungan, wisatawan, pemesanan, pembayaran, layanan tambahan, dan pembagian pendapatan. Selain itu, aplikasi ini juga memiliki fitur untuk melakukan pengukuran dan prediksi capaian indikator SDGs.

### 1.2 Tujuan Produk

Tujuan dibuatnya Finjeli Hub adalah:
1. Memudahkan pengelola dalam mengelola data dan kegiatan operasional Desa Wisata Hanjeli.
2. Membantu pengelola mencatat dan mengelola pemesanan serta pembayaran wisatawan.
3. Memudahkan pengelola dalam mengatur layanan tambahan yang dipilih oleh wisatawan.
4. Membantu proses perhitungan dan pembagian pendapatan kepada pihak penerima.
5. Membantu pengelola melihat hasil pengukuran dan prediksi capaian indikator SDGs.
6. Membuat pengelolaan data menjadi lebih rapi sehingga informasi yang dibutuhkan dapat ditemukan dengan lebih mudah.

---
## 2. User Roles
### 2.1 Admin

Admin merupakan pengguna yang memiliki akses penuh untuk mengelola seluruh fitur pada Finjeli Hub. Admin dapat mengelola data pengguna, pihak penerima, paket wisata, layanan, rekening, mitra, indikator SDGs, jadwal kunjungan, wisatawan, pemesanan, pembayaran, dan pembagian pendapatan. Selain itu, Admin juga dapat mengakses fitur pengukuran dan melihat hasil prediksi capaian indikator SDGs.

---
## 3. Core Features & User Stories
### 3.1 Core Features
Finjeli Hub memiliki beberapa fitur utama yang digunakan Admin untuk mengelola kegiatan Desa Wisata Hanjeli, yaitu:
1. **Dashboard:** Menampilkan ringkasan informasi dan aktivitas desa wisata.
2. **Manajemen User:** Mengelola data pengguna sistem.
3. **Master Data Wisata:** Mengelola data pihak penerima, paket wisata, layanan, dan rekening.
4. **Master Data SDGs:** Mengelola data mitra dan indikator SDGs.
5. **Operasional Wisata:** Mengelola jadwal kunjungan dan data wisatawan.
6. **Transaksi Wisata:** Mengelola pemesanan, pembayaran, dan pembagian pendapatan.
7. **Monitoring dan Evaluasi SDGs:** Mengelola pengukuran serta melihat hasil prediksi capaian indikator SDGs.

### 3.2 User Stories
Sebagai Admin, saya ingin:
1. Melihat ringkasan informasi desa wisata melalui dashboard.
2. Mengelola data pengguna agar akses sistem dapat diatur.
3. Mengelola data paket wisata, layanan, pihak penerima, dan rekening.
4. Mengelola data mitra dan indikator SDGs.
5. Mengatur jadwal kunjungan dan data wisatawan.
6. Mengelola transaksi pemesanan dan pembayaran wisatawan.
7. Mengelola pembagian pendapatan kepada pihak penerima.
8. Melakukan pengukuran dan melihat hasil prediksi capaian indikator SDGs.

---
## 4. Process Flow
Secara umum, alur penggunaan Finjeli Hub dimulai ketika Admin login ke dalam sistem. Setelah berhasil masuk, Admin akan diarahkan ke halaman dashboard. Selanjutnya, Admin dapat memilih menu sesuai kebutuhan untuk mengelola data atau menjalankan proses operasional desa wisata.

Alur penggunaan sistem:
1. Admin membuka halaman login Finjeli Hub.
2. Admin memasukkan email dan password.
3. Sistem memeriksa data login.
4. Jika data benar, Admin masuk ke halaman dashboard.
5. Admin memilih menu yang ingin digunakan.
6. Sistem menampilkan halaman sesuai menu yang dipilih.
7. Admin melakukan pengelolaan data atau menjalankan proses yang tersedia.
8. Sistem menyimpan perubahan dan menampilkan informasi hasil proses.
9. Admin dapat melanjutkan ke menu lain atau keluar dari sistem.

---
## 5. UI/UX Guidelines
Finjeli Hub dirancang dengan tampilan yang sederhana agar mudah digunakan oleh Admin. Beberapa pedoman tampilan sistem meliputi:
1. Menggunakan warna yang sesuai dengan identitas Desa Wisata Hanjeli, terutama warna hijau.
2. Menyediakan menu navigasi untuk memudahkan Admin berpindah antarhalaman.
3. Menggunakan tabel untuk menampilkan data agar lebih mudah dibaca dan dikelola.
4. Menyediakan formulir untuk menambah dan mengubah data.
5. Menampilkan notifikasi setelah Admin melakukan suatu proses, seperti menyimpan, mengubah, atau menghapus data.
6. Menampilkan informasi secara jelas agar Admin mudah memahami isi setiap halaman.


---
## 6. Database Design
Finjeli Hub menggunakan database MySQL untuk menyimpan data yang digunakan dalam pengelolaan Desa Wisata Hanjeli. Database ini terdiri dari beberapa tabel yang saling berhubungan dan digunakan untuk mendukung setiap fitur yang tersedia di dalam aplikasi.

### 6.1 Struktur Tabel
Tabel dalam database Finjeli Hub dikelompokkan berdasarkan fungsi masing-masing, yaitu:

**1. Tabel Master Data**
Digunakan untuk menyimpan data utama yang dibutuhkan dalam kegiatan operasional, meliputi:
- `users`: Menyimpan data akun pengguna.
- `paket_wisata`: Menyimpan data paket wisata.
- `layanan`: Menyimpan data layanan wisata.
- `kategori_layanan`: Menyimpan kategori layanan.
- `pihak_penerima`: Menyimpan data pihak penerima pendapatan.
- `jenis_pihaks`: Menyimpan jenis pihak penerima.
- `rekening`: Menyimpan informasi rekening pembayaran.
- `metode_pembayaran`: Menyimpan data metode pembayaran.
- `satuan_hargas`: Menyimpan data satuan harga.
- `detail_paket_wisata`: Menghubungkan paket wisata dengan layanan yang termasuk di dalamnya.
- `layanan_pihak_penerima`: Menghubungkan layanan dengan pihak penerima.

**2. Tabel Master Data SDGs**
Digunakan untuk menyimpan data yang berkaitan dengan indikator dan tujuan SDGs, meliputi:
- `indikator_sdgs`: Menyimpan data indikator SDGs.
- `kategori_sdgs`: Menyimpan kategori indikator SDGs.
- `tujuan_sdgs`: Menyimpan data tujuan SDGs.
- `satuan_sdgs`: Menyimpan satuan pengukuran indikator SDGs.
- `mitra`: Menyimpan data mitra.
- `jenis_mitra`: Menyimpan jenis mitra.

**3. Tabel Operasional dan Transaksi Wisata**
Digunakan untuk mencatat kegiatan kunjungan dan transaksi wisata, meliputi:
- `jadwal_kunjungan`: Menyimpan jadwal dan kuota kunjungan.
- `wisatawans`: Menyimpan data wisatawan.
- `pemesanans`: Menyimpan data pemesanan paket wisata.
- `pemesanan_jadwal`: Menghubungkan data pemesanan dengan jadwal kunjungan.
- `pembayarans`: Menyimpan data pembayaran.
- `layanan_tambahan`: Menyimpan layanan tambahan dalam pemesanan.
- `detail_wisatawan_tambahan`: Menyimpan data tambahan wisatawan pada pemesanan.

**4. Tabel Pembagian Pendapatan**
Digunakan untuk menyimpan data perhitungan dan pembagian pendapatan, meliputi:
- `pembagian_pendapatan`: Menyimpan data pembagian pendapatan.
- `detail_pembagian_pendapatan`: Menyimpan rincian pembagian pendapatan berdasarkan pemesanan, layanan, dan pihak penerima.

**5. Tabel Pengukuran dan Prediksi SDGs**
Digunakan untuk menyimpan hasil pengukuran dan prediksi yang berkaitan dengan kegiatan wisata dan indikator SDGs, meliputi:
- `pengukuran_sdg`: Menyimpan hasil pengukuran indikator SDGs.
- `hasil_prediksi_sdg`: Menyimpan hasil prediksi indikator SDGs.
- `hasil_prediksi_musiman`: Menyimpan hasil prediksi berdasarkan musim kunjungan.
- `hasil_prediksi_pendapatans`: Menyimpan hasil prediksi pendapatan.

### 6.2 Relasi Antar Tabel
Setiap tabel memiliki hubungan sesuai dengan kebutuhan proses dalam aplikasi. Beberapa hubungan antar tabel yang digunakan antara lain:
1. Tabel `paket_wisata` berhubungan dengan tabel `layanan` melalui tabel `detail_paket_wisata`.
2. Tabel `pemesanans` berhubungan dengan tabel `wisatawans`, `paket_wisata`, dan `jadwal_kunjungan`.
3. Tabel `pemesanans` dan `jadwal_kunjungan` juga dihubungkan melalui tabel `pemesanan_jadwal`.
4. Tabel `layanan` berhubungan dengan tabel `kategori_layanan`, `pihak_penerima`, dan `satuan_hargas`.
5. Tabel `pihak_penerima` berhubungan dengan tabel `jenis_pihaks`.
6. Tabel `pembagian_pendapatan` memiliki hubungan dengan tabel `users` dan tabel `detail_pembagian_pendapatan`.
7. Tabel `indikator_sdgs` berhubungan dengan tabel `kategori_sdgs` dan `satuan_sdgs`.
8. Tabel `pengukuran_sdg` berhubungan dengan tabel `indikator_sdgs`.
9. Tabel `mitra` berhubungan dengan tabel `jenis_mitra`.

Relasi tersebut membantu menghubungkan data dari berbagai fitur sehingga proses pengelolaan wisata, transaksi, pembagian pendapatan, serta pengukuran dan prediksi SDGs dapat berjalan sesuai kebutuhan sistem.

## 7. Batasan Sistem (Constraints & Out of Scope)
### 7.1 Constraints (Batasan Sistem)
Batasan dalam pengembangan Finjeli Hub meliputi:
1. Sistem berbasis web dan dikembangkan menggunakan Laravel serta Filament 3.3.0.
2. Sistem membutuhkan koneksi internet untuk mengakses aplikasi.
3. Akses pengelolaan sistem hanya diberikan kepada Admin yang telah terdaftar dan berhasil login.
4. Perhitungan pembagian pendapatan dan prediksi capaian SDGs bergantung pada data yang dimasukkan ke dalam sistem.
5. Sistem menggunakan database MariaDB untuk menyimpan data aplikasi.

### 7.2 Out of Scope (Di Luar Cakupan Sistem)
Fitur yang belum menjadi cakupan pengembangan Finjeli Hub pada versi awal meliputi:
1. Integrasi pembayaran otomatis menggunakan payment gateway.
2. Integrasi pemesanan dengan platform wisata pihak ketiga.
3. Pengembangan aplikasi mobile khusus Android dan iOS.
4. Pengelolaan transaksi keuangan di luar aktivitas Desa Wisata Hanjeli.
5. Pengiriman laporan otomatis ke instansi eksternal.