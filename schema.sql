-- ============================================================================
-- Schema & Seed Data Tugas Besar BBK3CAB3 - Komputasi Awan
-- Database: db_tubes_awan (Integrated Database on db-server-1)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS db_tubes_awan
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_tubes_awan;

-- 1. Tabel autentikasi pengguna
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'member') DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel data anggota kelompok (ditampilkan di halaman Dashboard)
CREATE TABLE IF NOT EXISTS team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    role_in_team VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Seed data akun uji login (Password semua akun di bawah: Awan2026!)
-- Hash menggunakan algoritma bcrypt ($2y$10$) yang kompatibel dengan password_verify() PHP
INSERT IGNORE INTO users (username, password_hash, full_name, role) VALUES
('admin', '$2y$10$YfgYGsMqJu0TGYwJzh99s.Wn42G5Za/42MwEGYo0wl0B53aJuTV/O', 'Administrator Kelompok', 'admin'),
('nara',  '$2y$10$AkcSja7WWQFUz8Bn1YVho.PTnxKOV5xFexfLtHjxC7rZsfGA0tHwK', 'Sitti Naurah Bauw', 'member'),
('mia',   '$2y$10$DsDoZXybkurRKyDA.IUph.OVl8vm5O3wJ5MkMZxaQ/7S1iCmVLbXu', 'Mia Stacia Adelia Effendi', 'member');

-- 4. Seed data anggota kelompok (sesuaikan email jika perlu)
INSERT IGNORE INTO team_members (nim, name, role_in_team, email) VALUES
('102022400134', 'Mia Stacia Adelia Effendi', 'Cloud Infra, Database & Load Balancer', 'miastaciaeffendi@gmail.com'),
('102022430071', 'Sitti Naurah Bauw', 'Web App, Deployment & QA Testing', 'sittinaurah@gmail.com');

-- ============================================================================
-- REFERENSI PEMBUATAN USER APLIKASI (Jalankan di MySQL Shell db-server-1)
-- Ganti 'GantiDenganPasswordKuat' dengan password yang sama seperti di .env
-- ============================================================================
-- CREATE USER IF NOT EXISTS 'app_user'@'%' IDENTIFIED BY 'GantiDenganPasswordKuat';
-- GRANT ALL PRIVILEGES ON db_tubes_awan.* TO 'app_user'@'%';
-- FLUSH PRIVILEGES;
