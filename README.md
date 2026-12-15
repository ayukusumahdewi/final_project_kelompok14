# SchoolCare - Sistem Informasi Nilai Akademik

Aplikasi web berbasis Pemrograman Berorientasi Objek (PBO) menggunakan PHP dan MySQL untuk mengelola data akademik sekolah dasar, mulai dari manajemen data siswa, guru, kelas, hingga penginputan dan rekapitulasi nilai rapor.

## 👥 Anggota Kelompok 14
* **Ayu Kusumah Dewi** (25416255201092) - *Konfigurasi Database, Layout & Autentikasi*
* **Maheza Aulia Azka Raihamizan** (25416255201105) - *Menu Admin (Data Siswa, Guru, Wali Murid)*
* **Laila Hafidz** (25416255201091) - *Menu Admin (Kelas, Mata Pelajaran, Pengaturan Nilai)*
* **Yulia Iqlima** (25416255201060 ) - *Menu Guru & Wali Murid*

## ✨ Fitur Utama Sistem
1. **Multi-Role Autentikasi:** Login terpisah berdasarkan hak akses (*Administrator*, *Guru Mata Pelajaran*, dan *Wali Murid*) dilengkapi proteksi CSRF.
2. **Modul Administrator:**
   * Manajemen CRUD Data Siswa, Guru, Wali Murid, Kelas, dan Mata Pelajaran (per tingkat kelas 1–6).
   * Manajemen Akun Pengguna dan Pengaturan Bobot Komponen Nilai.
   * Rekapitulasi Statistik & Laporan Akademik.
3. **Modul Guru Mata Pelajaran:**
   * Melihat daftar mata pelajaran dan kelas yang diampu.
   * Input, edit, dan rekapitulasi nilai akhir siswa.
4. **Modul Wali Murid:**
   * Memantau profil anak didik.
   * Melihat rincian nilai akademik beserta predikat dan rata-rata hasil belajar.

## 🛠️ Teknologi yang Digunakan
* **Bahasa Pemrograman:** PHP 8+ (Konsep OOP / Class & Object, PDO)
* **Database:** MySQL / MariaDB
* **Frontend:** HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons
* **Server Lokal:** Laragon / XAMPP

## 🚀 Cara Menjalankan Project
1. *Clone* repository ini ke dalam folder server lokal (`C:\laragon\www\` atau `C:\xampp\htdocs\`):
   ```bash
   git clone [https://github.com/ayukusumahdewi/final_project_kelompok14.git](https://github.com/ayukusumahdewi/final_project_kelompok14.git)
