
# Database Development Rules

## 1. General Rules
- Database Finjeli Hub menggunakan MySQL/MariaDB.
- Periksa struktur tabel dan migration sebelum melakukan perubahan.
- Pertahankan konsistensi nama tabel, kolom, dan relasi.
- Jangan mengubah struktur database tanpa alasan yang jelas.

## 2. Database Structure
- Gunakan migration Laravel untuk mengelola struktur tabel.
- Pastikan primary key dan foreign key sesuai dengan kebutuhan.
- Gunakan tipe data yang sesuai.
- Perhatikan constraint dan nullable pada setiap kolom.
- Hindari duplikasi data.

## 3. Relationships
- Pastikan relasi antar tabel sesuai dengan kebutuhan aplikasi.
- Periksa relasi pada Model sebelum mengubah query.
- Gunakan Eloquent Relationship jika memungkinkan.
- Jaga integritas data antar tabel.

## 4. Transactions
- Gunakan database transaction untuk proses yang melibatkan beberapa perubahan data.
- Pastikan seluruh proses berhasil sebelum melakukan commit.
- Lakukan rollback jika terjadi kegagalan.
- Hindari penyimpanan data sebagian pada proses transaksi yang saling berkaitan.

## 5. Data Safety
- Jangan menghapus data penting tanpa persetujuan.
- Jangan menggunakan migrate:fresh atau db:wipe tanpa persetujuan.
- Jangan melakukan truncate pada tabel yang memiliki relasi foreign key tanpa pemeriksaan.
- Jangan mengubah data produksi secara langsung.

## 6. Final Checks
- Periksa migration sebelum dijalankan.
- Pastikan relasi dan constraint berjalan dengan benar.
- Pastikan perubahan tidak menyebabkan error pada fitur lain.
