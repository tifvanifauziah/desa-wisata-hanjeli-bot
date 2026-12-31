
# Filament Development Rules

## 1. General Rules
- Project menggunakan Filament 3.3.0.
- Gunakan sintaks dan fitur yang kompatibel dengan Filament v3.
- Ikuti struktur Resource yang sudah digunakan dalam project.
- Jangan mengubah tampilan atau navigasi halaman lain tanpa kebutuhan.

## 2. Resources
- Gunakan Resource untuk pengelolaan data melalui admin panel.
- Pisahkan konfigurasi Form dan Table sesuai struktur project.
- Pastikan setiap Resource menggunakan Model dan tabel yang benar.
- Pertahankan nama menu dan urutan navigasi yang sudah ada.

## 3. Forms
- Gunakan komponen form Filament sesuai kebutuhan.
- Berikan label yang mudah dipahami.
- Tambahkan validasi pada field yang wajib diisi.
- Gunakan relationship field jika sesuai dengan relasi database.
- Pastikan proses create dan edit berjalan dengan benar.

## 4. Tables
- Gunakan kolom tabel sesuai data yang ingin ditampilkan.
- Sediakan pencarian, pengurutan, dan filter jika diperlukan.
- Gunakan Badge untuk menampilkan status.
- Pastikan data yang ditampilkan sesuai dengan database.
- Hindari penggunaan method yang tidak tersedia pada Filament 3.

## 5. Actions and Notifications
- Gunakan action yang sesuai untuk proses tambah, edit, dan hapus.
- Tampilkan notifikasi setelah proses berhasil atau gagal.
- Berikan konfirmasi sebelum menjalankan tindakan yang berisiko.

## 6. Dashboard and Widgets
- Pertahankan konsistensi tampilan dashboard.
- Pastikan widget menampilkan data yang benar.
- Jangan mengubah perhitungan atau sumber data widget tanpa memeriksa kebutuhan sistem.

## 7. Final Checks
- Pastikan Resource tidak menghasilkan error.
- Periksa kembali form, tabel, action, dan navigasi.
- Pastikan perubahan tidak mengganggu fitur Filament lainnya.
