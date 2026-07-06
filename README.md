# Latoro Laundry - Website Multi-Role (Native PHP)

Website laundry dengan 3 role: **Admin**, **Staff**, dan **User (Pembeli)**.
Dibangun dengan **Native PHP (PDO)** + **MySQL**, tampilan bergaya **SB Admin 2** (Bootstrap 4).

## Fitur Utama

### Admin (kelola utama)
- Melihat dashboard ringkasan (total user, staff, pesanan, dsb)
- Kelola User: tambah & **hapus langsung**
- Kelola Staff: tambah & **hapus langsung**
- **Menyetujui/menolak** pengajuan hapus akun dari staff
- Kelola semua pesanan laundry (ubah status & tanggal selesai)
- Punya semua fitur milik role User (bisa memesan laundry sendiri)
- Bisa beralih ke Halaman Publik

### Staff (pengurus/kelola user)
- Dashboard ringkasan
- Kelola User: tambah user baru
- **Tidak bisa hapus langsung** - hanya bisa **mengajukan permintaan hapus** ke Admin (dengan alasan)
- Melihat status pengajuan hapus miliknya (menunggu/disetujui/ditolak)
- Kelola pesanan laundry (ubah status & tanggal selesai)
- Bisa beralih ke Halaman Publik

### User / Pembeli (halaman publik)
- Registrasi & login mandiri
- Memesan laundry (pilih layanan, berat, catatan)
- Melihat riwayat pesanan, status laundry, dan **tanggal selesai**
- Membayar pesanan (transfer, QRIS, tunai, e-wallet)

## Instalasi

1. Jalankan XAMPP/Laragon (Apache + MySQL) atau environment PHP 8+ dengan ekstensi `pdo_mysql`.
2. Import `database.sql` ke MySQL (lewat phpMyAdmin atau `mysql -u root < database.sql`).
3. Sesuaikan kredensial database di `config/database.php` jika perlu.
4. Letakkan folder `latoro/` di dalam `htdocs` (XAMPP) lalu buka `http://localhost/latoro/index.php`.

## Akun Default (Seed Data)

| Role  | Email               | Password  |
|-------|---------------------|-----------|
| Admin | admin@latoro.com    | admin123  |
| Staff | staff@latoro.com    | staff123  |
| User  | user@latoro.com     | user123   |

## Struktur Folder

```
latoro/
├── admin/            -> Dashboard & kelola untuk role Admin
├── staff/             -> Dashboard & kelola untuk role Staff
├── config/            -> Koneksi database (PDO)
├── includes/          -> Partial: auth, header/footer publik & dashboard, sidebar
├── assets/            -> CSS & JS custom bergaya SB Admin 2
├── index.php          -> Halaman publik (beranda)
├── login.php          -> Login (semua role)
├── register.php       -> Registrasi akun User
├── order.php          -> Form pesan laundry
├── my_orders.php      -> Riwayat pesanan & tanggal selesai
├── pay.php            -> Pembayaran pesanan
├── switch_view.php    -> Toggle Admin/Staff antara Dashboard <-> Halaman Publik
└── database.sql       -> Skema database + data awal
```

## Alur Persetujuan Hapus Akun (Staff -> Admin)

1. Staff membuka **Kelola User**, klik **"Ajukan Hapus"** pada user yang ingin dihapus, isi alasan.
2. Sistem menyimpan pengajuan berstatus `pending` di tabel `delete_requests`.
3. Admin membuka menu **Persetujuan Hapus**, meninjau lalu klik **Setujui** atau **Tolak**.
4. Jika **disetujui**, akun target langsung terhapus dari database. Jika **ditolak**, akun tetap ada.
5. Staff dapat memantau status pengajuannya di menu **Pengajuan Hapus Saya**.

## Catatan

- Semua query menggunakan **PDO prepared statements** untuk mencegah SQL Injection.
- Password disimpan menggunakan `password_hash()` (bcrypt).
- Tampilan menggunakan struktur HTML/kelas ala SB Admin 2 (card, sidebar, topbar, form-user) tanpa fitur JS tambahan di luar toggle sidebar dasar.
