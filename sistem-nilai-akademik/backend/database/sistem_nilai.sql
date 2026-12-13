
CREATE DATABASE IF NOT EXISTS db_sistem_nilai;
USE db_sistem_nilai;

-- Tabel pengguna
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel peran
CREATE TABLE roles (
    id_role INT AUTO_INCREMENT PRIMARY KEY,
    nama_role VARCHAR(50) NOT NULL UNIQUE,
    kode_role VARCHAR(50) NOT NULL UNIQUE
);

-- Tabel penghubung pengguna dan peran
CREATE TABLE user_roles (
    id_user_role INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_role INT NOT NULL,

    UNIQUE KEY unik_user_role (id_user, id_role),

    FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON DELETE CASCADE,

    FOREIGN KEY (id_role)
        REFERENCES roles(id_role)
        ON DELETE CASCADE
);

-- Data peran awal
INSERT INTO roles (nama_role, kode_role) VALUES
('Admin', 'admin'),
('Guru Mata Pelajaran', 'guru_mapel'),
('Wali Kelas', 'wali_kelas'),
('Kepala Sekolah', 'kepala_sekolah'),
('Wali Murid', 'wali_murid');
