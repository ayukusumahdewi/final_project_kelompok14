<?php
session_start();
 fitur_admin
require_once '../../config/Database.php';
require_once '../../classes/Siswa.php';

require_once __DIR__ . '/../../../backend/config/Database.php';
require_once __DIR__ . '/../../../backend/classes/Siswa.php';
 main

if (!isset($_SESSION['id_user']) || ($_SESSION['peran_aktif'] ?? '') !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

 fitur_admin
$siswa = new Siswa();
$dataKelas = $siswa->getKelas();
?>


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$siswa = new Siswa();
$dataKelas = $siswa->getKelas();
$dataWali = $siswa->getWaliMurid();
?>
 main
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa SD - SchoolCare</title>
 fitur_admin
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background-color: #EBF4F1; color: #1F3832; }
        
        .card { 
            border: none; 
            border-radius: 20px; 
            background: #FFFFFF;
            box-shadow: 0 15px 35px rgba(15, 118, 110, 0.08); 
        }

        /* Styling Kotak Input & Select yang Dipercantik */
        .form-label {
            font-weight: 600;
            color: #0F766E;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            background-color: #F4FBF9;
            border: 2px solid #D1EBE5;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 15px;
            color: #145D55;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: #92BDB5;
        }

        .form-control:focus, .form-select:focus {
            background-color: #FFFFFF;
            border-color: #0F766E;
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.15);
            color: #0F766E;
        }

        /* Kustomisasi Dropdown Select agar Elegan */
        .form-select {
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230F766E' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px 12px;
        }

        .btn-teal { 
            background-color: #0F766E; 
            color: #FFFFFF; 
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-teal:hover { 
            background-color: #115E59; 
            color: #FFFFFF; 
            box-shadow: 0 6px 15px rgba(15, 118, 110, 0.3);
        }

        .btn-outline-secondary {
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            border: 2px solid #CBD5E1;
        }
    </style>
</head>
<body>


    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css)" rel="stylesheet">
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css](https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css)" rel="stylesheet">
    <link href="[https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap](https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap)" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background-color: #EBF4F1; color: #1F3832; }
        .card { border: none; border-radius: 20px; background: #FFFFFF; box-shadow: 0 15px 35px rgba(15, 118, 110, 0.08); }
        .form-label { font-weight: 600; color: #0F766E; font-size: 14px; margin-bottom: 8px; }
        .form-control, .form-select { background-color: #F4FBF9; border: 2px solid #D1EBE5; border-radius: 12px; padding: 12px 16px; font-size: 15px; color: #145D55; transition: all 0.3s ease; }
        .form-control::placeholder { color: #92BDB5; }
        .form-control:focus, .form-select:focus { background-color: #FFFFFF; border-color: #0F766E; box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.15); color: #0F766E; }
        .form-select { cursor: pointer; background-image: url("data:image/svg+xml,%3csvg xmlns='[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230F766E' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 1rem center; background-size: 16px 12px; }
        .btn-teal { background-color: #0F766E; color: #FFFFFF; border-radius: 12px; padding: 12px 24px; font-weight: 600; transition: 0.3s; }
        .btn-teal:hover { background-color: #115E59; color: #FFFFFF; box-shadow: 0 6px 15px rgba(15, 118, 110, 0.3); }
        .btn-outline-secondary { border-radius: 12px; padding: 12px 24px; font-weight: 600; border: 2px solid #CBD5E1; }
    </style>
</head>
<body>
 main
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 p-md-5">
                <div class="card-body p-0">
 fitur_admin
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-teal bg-opacity-10 text-teal p-3 rounded-4 me-3" style="background: #E6F4F1; color: #0F766E;">

                    <div class="d-flex align-items-center mb-4">
                        <div class="p-3 rounded-4 me-3" style="background: #E6F4F1; color: #0F766E;">
 main
                            <i class="bi bi-person-plus-fill fs-3"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-1 text-dark">Tambah Data Siswa SD</h3>
                            <p class="text-muted mb-0 small">Masukkan data lengkap siswa Sekolah Dasar baru.</p>
                        </div>
                    </div>

                    <form action="simpan.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
 fitur_admin


 main
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIS (Nomor Induk Siswa)</label>
                                <input type="text" name="nis" class="form-control" placeholder="Contoh: 12345" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NISN (Opsional)</label>
                                <input type="text" name="nisn" class="form-control" placeholder="Nomor Induk Siswa Nasional">
                            </div>
                        </div>
 fitur_admin


 main
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap Siswa</label>
                            <input type="text" name="nama_siswa" class="form-control" placeholder="Masukkan nama lengkap anak" required>
                        </div>
 fitur_admin


 main
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelas SD</label>
                                <select name="id_kelas" class="form-select" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach ($dataKelas as $kelas): ?>
                                        <option value="<?= (int) $kelas['id_kelas'] ?>"><?= htmlspecialchars($kelas['nama_kelas']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
 fitur_admin


 main
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota kelahiran">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control">
                            </div>
                        </div>
 fitur_admin


 main
                        <div class="mb-3">
                            <label class="form-label">Orang Tua / Wali Murid</label>
                            <select name="id_wali" class="form-select">
                                <option value="">-- Pilih Wali Murid (Opsional) --</option>
 fitur_admin
                                
                                <?php 
                                // Ambil data wali murid
                                $dataWali = $siswa->getWaliMurid();
                                foreach ($dataWali as $wali): 
                                ?>
                                
                                <option value="<?= (int) $wali['id_wali'] ?>"><?= htmlspecialchars($wali['nama_wali']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>


                                <?php foreach ($dataWali as $wali): ?>
                                    <option value="<?= (int) $wali['id_wali'] ?>"><?= htmlspecialchars($wali['nama_wali']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
 main
                        <div class="mb-4">
                            <label class="form-label">Alamat Tempat Tinggal</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap rumah siswa"></textarea>
                        </div>
 fitur_admin


 main
                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-teal">Simpan Data Siswa</button>
                        </div>
                    </form>
 fitur_admin


 main
                </div>
            </div>
        </div>
    </div>
</div>
 fitur_admin

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js)"></script>
 main
</body>
</html>