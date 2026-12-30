# Tugas Besar Cloud Computing (BBK3CAB3)

Aplikasi web PHP Native untuk Tugas Besar Cloud Computing. Aplikasinya berjalan di dua webserver, memakai satu database MySQL bersama, dan diakses lewat Application Load Balancer di AWS EC2.

## Anggota kelompok

Kelas SI-48-01

| Nama | NIM | Peran |
| :--- | :--- | :--- |
| Sitti Naurah Bauw | 102022430071 | Web Application, Deployment, Testing & Dokumentasi |
| Mia Stacia Adelia Effendi | 102022400134 | Cloud Infrastructure, Database Server & Load Balancer |

## Ringkasan arsitektur

Semua resource ada di region Asia Pacific (Sydney, `ap-southeast-2`), memakai instance `t3.micro` dengan Ubuntu Server 24.04 LTS.

- Load balancer (`lb-tubes`): Application Load Balancer di HTTP port 80, dengan Target Group `tg-tubes` dan health check ke `/health.php`.
- Webserver (`web-server-1` dan `web-server-2`): Apache2, PHP, dan PDO MySQL, masing-masing di Availability Zone yang berbeda (`ap-southeast-2a` dan `ap-southeast-2b`). Dashboard menampilkan angka instance, `1` atau `2`.
- Database server (`db-server-1`): MySQL Server dengan database `db_tubes_awan`. Kedua webserver terhubung lewat Private IPv4 di port `3306`.
- Autentikasi: stateless signed cookie (HMAC-SHA256). `SESSION_SECRET` sama di kedua webserver, jadi sesi login tidak hilang saat request pindah instance.

## Struktur file

- `index.php` / `login.php`: halaman login. Password dicek dengan `password_verify()` terhadap tabel `users`.
- `dashboard.php`: menu utama, menampilkan `INSTANCE_ID` dan data tabel `team_members`.
- `logout.php`: menghapus cookie autentikasi dan mengembalikan pengguna ke halaman login.
- `health.php`: endpoint health check untuk ALB, membalas `HTTP 200 OK`. Dengan `?db=1`, endpoint ini juga mengecek koneksi database.
- `config.php` dan `auth.php`: membaca `.env`, membuka koneksi PDO MySQL, dan memvalidasi signed cookie.
- `schema.sql`: membuat database, tabel, dan seed data.
- `.env.example`: template variabel lingkungan. File `.env` asli tidak ikut ter-commit karena ada di `.gitignore`.

## Akun uji login

Semua akun uji di `schema.sql` memakai password `Awan2026!`: `admin`, `nara`, dan `mia`.

## Deployment di AWS EC2

1. Jalankan `schema.sql` di `db-server-1`, lalu buat user aplikasi `app_user` untuk database `db_tubes_awan`.
2. Clone repository ke `/var/www/html` di `web-server-1` dan `web-server-2`:

   ```bash
   sudo rm -rf /var/www/html/*
   sudo git clone https://github.com/naur6h/tubes-cc-web.git /var/www/html
   cd /var/www/html
   sudo cp .env.example .env
   sudo nano .env
   ```
