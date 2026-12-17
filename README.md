# Manajemen User PHP

Aplikasi login multi-level sederhana menggunakan PHP, MySQLi, dan session. Role yang tersedia: Admin, Pegawai, dan Pengurus.

## Menjalankan

1. Buat database dengan mengimpor [`database.sql`](database.sql) melalui phpMyAdmin atau MySQL CLI.
2. Sesuaikan host, nama database, username, dan password di bagian atas [`koneksi.php`](koneksi.php) dengan konfigurasi MySQL lokal.
3. Letakkan folder ini di document root web server (misalnya `htdocs`) dan buka `index.php` melalui server PHP.
4. Masuk dengan akun contoh berikut. Semua akun contoh memakai password `password`.

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `password` |
| Pegawai | `pegawai` | `password` |
| Pengurus | `pengurus` | `password` |

Ganti password contoh sebelum memakai aplikasi di lingkungan nyata. Password disimpan sebagai hash menggunakan `password_hash()`.
