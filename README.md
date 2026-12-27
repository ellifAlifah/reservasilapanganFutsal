# Sistem Reservasi Lapangan

Website ini adalah sistem manajemen reservasi lapangan olahraga berbasis web (CRUD).

## Fitur

1.  **Autentikasi**: Login dan Registrasi untuk Admin dan User.
2.  **Admin Panel**:
    *   Dashboard Statistik.
    *   Kelola Data Lapangan (Tambah, Edit, Hapus).
    *   Kelola Pemesanan (Konfirmasi, Tolak, Selesai).
    *   Laporan Pendapatan Bulanan.
3.  **User Panel**:
    *   Melihat daftar lapangan.
    *   Booking lapangan (Cek ketersediaan otomatis).
    *   Upload bukti pembayaran.
    *   Riwayat pemesanan.
    *   Pembatalan booking (Maksimal H-2 jam sebelum main).

## Instalasi

1.  Pastikan XAMPP sudah terinstall dan Apache & MySQL berjalan.
2.  Folder proyek ini harus berada di `htdocs`.
3.  Database sudah otomatis dibuat menggunakan script `install.php`. Jika belum, jalankan `http://localhost/reservasilapanganFutsal/install.php` di browser sekali saja.
4.  Buka website di `http://localhost/reservasilapanganFutsal/`.

## Akun Default Admin

*   **Email**: `admin@admin.com`
*   **Password**: `admin`

## Struktur Folder

*   `admin/` - Halaman khusus admin.
*   `user/` - Halaman khusus user.
*   `includes/` - File komponen (header, footer, navbar, functions).
*   `config/` - Koneksi database.
*   `assets/` - CSS, JS, Gambar, Uploads.
