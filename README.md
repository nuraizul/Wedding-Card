# Kad Jemputan Kahwin

Kad jemputan digital dengan RSVP, ucapan tetamu dan kiraan kehadiran.

## Jalankan di Railway

1. Tambah service **MySQL** dalam project Railway.
2. Deploy repo ini sebagai service baru (Railway akan guna `Dockerfile`).
3. Dalam tab **Variables** service web, tambah:
   - `ADMIN_USER` dan `ADMIN_PASSWORD` untuk halaman admin.
4. Halaman admin: `https://<domain-anda>/admin/check.php`

Variables MySQL (`MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE`) dicipta automatik oleh Railway. Pastikan variables ini boleh diakses oleh service web.

## Jalankan secara local

Set environment variables MySQL anda atau guna nilai default (`127.0.0.1`, `root`, tanpa password, database `kad_kahwin`).
