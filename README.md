# Tugas Besar BBK3CAB3 – Komputasi Awan

Aplikasi web dinamis berbasis PHP Native untuk implementasi arsitektur Multi-Instance Webserver, Integrated Database Server, dan Application Load Balancer pada Amazon Web Services (AWS EC2).

## Anggota Kelompok (SI-48-01 – Telkom University)

| Nama | NIM | Peran |
| :--- | :--- | :--- |
| Sitti Naurah Bauw | 102022430071 | Web Application, Deployment, Testing & Dokumentasi |
| Mia Stacia Adelia Effendi | 102022400134 | Cloud Infrastructure, Database Server & Load Balancer |

## Ringkasan Arsitektur

Seluruh infrastruktur dijalankan pada region **Asia Pacific (Jakarta / `ap-southeast-3`)** menggunakan tipe instance `t3.micro` dan sistem operasi **Ubuntu Server 24.04 LTS**:

- **Load Balancer (`lb-tubes`):** Application Load Balancer (HTTP Port 80) dengan Target Group (`tg-tubes`) dan health check ke `/health.php`.
- **Webserver (`web-server-1` & `web-server-2`):** Apache2 + PHP + PDO MySQL pada dua Availability Zone berbeda (`ap-southeast-3a` dan `ap-southeast-3b`), menampilkan indikator instance `1` dan `2`.
- **Database Server (`db-server-1`):** MySQL Server (`db_tubes_awan`) yang diakses oleh kedua webserver melalui Private IPv4 pada port `3306`.
- **Autentikasi:** Menggunakan stateless signed cookie (HMAC-SHA256) dengan `SESSION_SECRET` yang identik pada kedua webserver agar sesi login tetap bertahan saat traffic berpindah antar-instance.

## Struktur File

- `index.php` / `login.php` – Halaman login (validasi `password_verify()` ke tabel `users`).
- `dashboard.php` – Menu utama menampilkan indikator `INSTANCE_ID` dan data tabel `team_members`.
- `logout.php` – Menghapus cookie autentikasi dan kembali ke halaman login.
- `health.php` – Endpoint health check untuk ALB (`HTTP 200 OK`; mendukung `?db=1` untuk cek koneksi DB).
- `config.php` & `auth.php` – Loader `.env`, koneksi PDO MySQL, dan validasi signed cookie.
- `schema.sql` – Skrip pembuatan database, tabel, dan seed data.
- `.env.example` – Template variabel lingkungan (file `.env` asli diabaikan oleh `.gitignore`).

## Akun Uji Login

Password untuk seluruh akun uji pada `schema.sql` adalah `Awan2026!`:
- `admin`
- `nara`
- `mia`

## Deployment pada AWS EC2

1. Jalankan `schema.sql` pada `db-server-1` dan buat user aplikasi `app_user` untuk database `db_tubes_awan`.
2. Clone repository ke `/var/www/html` pada `web-server-1` dan `web-server-2`:
   ```bash
   sudo rm -rf /var/www/html/*
   sudo git clone <URL_REPO_GITHUB> /var/www/html
   cd /var/www/html
   sudo cp .env.example .env
   sudo nano .env
