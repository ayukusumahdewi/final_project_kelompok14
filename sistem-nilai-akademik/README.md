# Aplikasi Pengelolaan Nilai Berbasis Web (AKADEMIKA)

**AKADEMIKA** (*Aplikasi Kegiatan Ajar Dan Evaluasi Murid Interaktif Kelas Aktif*) adalah **Aplikasi Pengelolaan Nilai Berbasis Web** dengan pendekatan Pemrograman Berorientasi Objek (PBO) menggunakan PHP dan MySQL untuk mengelola data akademik sekolah dasar, mulai dari manajemen data siswa, guru, kelas, hingga penginputan dan rekapitulasi nilai rapor.

## Akses Aplikasi (Live Demo)
Aplikasi ini telah di-deploy dan dapat diakses secara online melalui tautan berikut:
- **URL Aplikasi:** `https://domain-kamu.com` *(ganti dengan link hosting kelompok kalian)*

## Anggota Kelompok 14
- **Ayu Kusumah Dewi** (25416255201092) - *Konfigurasi Database, Layout & Autentikasi*
- **Maheza Aulia Azka Raihamizan** (25416255201105) - *Menu Admin (Data Siswa, Guru, Wali Murid)*
- **Laila Hafidz** (25416255201091) - *Menu Admin (Kelas, Mata Pelajaran, Pengaturan Nilai)*
- **Yulia Iqlima** (25416255201060) - *Menu Guru & Wali Murid*

## Fitur Utama Sistem
1. **Multi-Role Autentikasi:** Login terpisah berdasarkan hak akses (*Administrator*, *Guru Mata Pelajaran*, dan *Wali Murid*) dilengkapi proteksi CSRF.
2. **Modul Administrator:**
   - Manajemen CRUD Data Siswa, Guru, Wali Murid, Kelas, dan Mata Pelajaran (per tingkat kelas 1–6).
   - Manajemen Akun Pengguna dan Pengaturan Bobot Komponen Nilai.
   - Rekapitulasi Statistik & Laporan Akademik.
3. **Modul Guru Mata Pelajaran:**
   - Melihat daftar mata pelajaran dan kelas yang diampu.
   - Input, edit, dan rekapitulasi nilai akhir siswa.
4. **Modul Wali Murid:**
   - Memantau profil anak didik.
   - Melihat rincian nilai akademik beserta predikat dan rata-rata hasil belajar.

## Desain dan Analisis Algoritma (DAA)
Bagian ini merangkum pendekatan algoritma dan efisiensi komputasi pada fitur utama **Aplikasi Pengelolaan Nilai Berbasis Web (AKADEMIKA)**:
- **Pengurutan Data & Peringkat Nilai:** Mengurutkan daftar siswa berdasarkan nilai rata-rata atau abjad menggunakan algoritma *sorting* (misalnya *Merge Sort* / *Quick Sort* atau pengurutan terindeks pada query/proses PHP) dengan kompleksitas waktu rata-rata $O(n \log n)$ untuk $n$ jumlah siswa.
- **Pencarian Data Siswa / Mapel:** Pencarian cepat data berdasarkan NIS, nama siswa, atau kode mata pelajaran menggunakan indeks database / *Binary Search* pada data terurut ($O(\log n)$) atau *Linear Search* ($O(n)$) pada data tidak terurut.
- **Perhitungan Nilai Akhir & Predikat:** Evaluasi bobot komponen nilai (tugas, UTS, UAS, dan sikap/keterampilan sesuai aturan sekolah dasar) berjalan dalam waktu konstan $O(1)$ per record siswa.

*(Sesuaikan bagian di atas dengan algoritma spesifik yang benar-benar kalian implementasikan atau bahas di laporan DAA.)*

## Teknologi yang Digunakan
- **Bahasa Pemrograman:** PHP 8+ (Konsep OOP / Class & Object, PDO)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons
- **Deployment & Server:** Web Hosting (cPanel / hPanel) & Server Lokal (Laragon / XAMPP)

## Cara Menjalankan Project

### A. Akses Melalui Hosting (Online)
1. Buka browser dan kunjungi alamat website pada tautan live demo di atas.
2. Login menggunakan akun yang tersedia sesuai peran (*Administrator*, *Guru*, atau *Wali Murid*).

### B. Instalasi di Server Lokal (Offline)
1. *Clone* repository ini ke dalam folder server lokal (`C:\laragon\www\` atau `C:\xampp\htdocs\`):
   ```bash
   git clone [https://github.com/ayukusumahdewi/final_project_kelompok14.git](https://github.com/ayukusumahdewi/final_project_kelompok14.git)