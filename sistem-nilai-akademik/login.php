<?php

session_start();

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

// Membuat CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Mengambil pesan error
$pesanError = $_SESSION['pesan_error'] ?? '';
unset($_SESSION['pesan_error']);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SchoolCare</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">


    <style>

        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            background: #0F766E;
            overflow-x: hidden;
        }


        /* =====================================
           LAYOUT UTAMA
        ===================================== */

        .login-wrapper {
            width: 100%;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 58% 42%;
            overflow: hidden;
        }


        /* =====================================
           BAGIAN KIRI
        ===================================== */

        .login-left {
            background: #FFFFFF;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            overflow: hidden;
            border-radius: 0 0 100px 0;
        }


        /* BRAND */

        .brand {
            position: absolute;
            top: 30px;
            left: 40px;
            display: flex;
            align-items: center;
            gap: 13px;
            z-index: 3;
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: #DDF3ED;
            color: #0F766E;
            border-radius: 17px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
        }

        .brand h4 {
            color: #0F766E;
            font-weight: 800;
            margin: 0;
            font-size: 30px;
        }

        .brand small {
            color: #72958D;
            font-size: 13px;
        }


        /* ORNAMEN BAGIAN KIRI */

        .circle {
            position: absolute;
            border-radius: 50%;
            background: #DDF3ED;
            opacity: .8;
        }

        .circle-one {
            width: 100px;
            height: 100px;
            top: 15%;
            left: 10%;
        }

        .circle-two {
            width: 55px;
            height: 55px;
            top: 20%;
            right: 10%;
        }

        .circle-three {
            width: 90px;
            height: 90px;
            bottom: 10%;
            right: 12%;
        }

        .circle-four {
            width: 45px;
            height: 45px;
            bottom: 12%;
            left: 8%;
        }


        /* ILUSTRASI SEKOLAH */

        .illustration-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 680px;
            text-align: center;
            margin-top: 45px;
        }

        .school-illustration {
            width: 100%;
            background: #DDF3ED;
            border-radius: 45% 55% 48% 52% / 48% 45% 55% 52%;
            padding: 15px;
        }

        .school-illustration svg {
            width: 100%;
            height: auto;
            display: block;
        }

        .illustration-content h3 {
            color: #0F766E;
            font-size: 34px;
            font-weight: 800;
            margin-top: 25px;
        }

        .illustration-content p {
            color: #64877F;
            font-size: 16px;
            line-height: 1.9;
            max-width: 520px;
            margin: 10px auto;
        }


        /* =====================================
           BAGIAN KANAN
        ===================================== */

        .login-right {
            background: #0F766E;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px clamp(25px, 4vw, 65px);
            position: relative;
        }

        .login-content {
            width: 100%;
            max-width: 470px;
            position: relative;
            z-index: 2;
        }


        /* JUDUL LOGIN */

        .login-title {
            text-align: center;
            color: #FFFFFF;
            font-size: 52px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .login-subtitle {
            text-align: center;
            color: #D4F0E9;
            font-size: 15px;
            margin-bottom: 30px;
        }


        /* CARD LOGIN */

        .login-card {
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .login-card-header {
            color: #FFFFFF;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 22px;
        }


        /* FORM */

        .form-label {
            color: #E4F7F1;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            background: #DDF3ED;
            color: #174B43;
            border: 1px solid #B4DED2;
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 15px;
            min-height: 50px;
        }

        .form-control::placeholder {
            color: #7B9D94;
        }

        .form-control:focus,
        .form-select:focus {
            background: #FFFFFF;
            color: #174B43;
            border-color: #8BD4C2;
            box-shadow: 0 0 0 4px rgba(255,255,255,.15);
        }

        .form-select option {
            background: #FFFFFF;
            color: #174B43;
        }


        /* TOMBOL LOGIN */

        .btn-login {
            width: 100%;
            background: #55B8A9;
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-size: 17px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-login:hover {
            background: #70CBBB;
            color: #FFFFFF;
        }

        .btn-wali {
            width: 100%;
            background: transparent;
            color: #FFFFFF;
            border: 2px solid #73CABB;
            border-radius: 10px;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-wali:hover {
            background: #55B8A9;
            color: #FFFFFF;
        }


        /* LOGIN WALI MURID */

        .wali-title {
            color: #FFFFFF;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-info {
            color: #D4F0E9;
            font-size: 13px;
            line-height: 1.8;
        }


        /* FOOTER */

        .footer {
            color: #D4F0E9;
            font-size: 12px;
            text-align: center;
            margin-top: 20px;
        }


        /* ORNAMEN BAGIAN KANAN */

        .right-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }

        .right-circle-one {
            width: 230px;
            height: 230px;
            top: -90px;
            right: -90px;
        }

        .right-circle-two {
            width: 160px;
            height: 160px;
            bottom: -60px;
            left: -70px;
        }


        /* =====================================
           RESPONSIVE TABLET DAN LAPTOP KECIL
        ===================================== */

        @media (max-width: 1000px) {

            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-left {
                display: none;
            }

            .login-right {
                min-height: 100vh;
                padding: 30px 20px;
            }

            .login-content {
                max-width: 500px;
            }

        }


        /* =====================================
           RESPONSIVE HP
        ===================================== */

        @media (max-width: 480px) {

            .login-card {
                padding: 18px;
            }

            .login-title {
                font-size: 36px;
            }

            .login-subtitle {
                font-size: 13px;
            }

            .login-card-header {
                font-size: 16px;
            }

            .form-label {
                font-size: 14px;
            }

            .form-control,
            .form-select {
                font-size: 14px;
            }

        }
        
        /* ===================================== DROPDOWN PILIHAN LOGIN ===================================== */
        
        .select-wrapper {
            position: relative;
            width: 100%;
        }

        .select-wrapper .form-select {
            width: 100%;
            height: 56px;
            padding: 12px 48px 12px 18px;
            background-color: #E5F6F1;
            color: #145D55;
            border: 2px solid #B5DED3;
            border-radius: 13px;
            font-size: 16px;
            font-weight: 600;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            transition: all .3s ease;
        }
        
        .select-icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #0F766E;
            font-size: 18px;
            pointer-events: none;
            transition: .3s ease;
        }

        .select-wrapper .form-select:hover {
            border-color: #55B8A9;
            background-color: #F2FBF8;
        }

        .select-wrapper .form-select:focus {
            background-color: #FFFFFF;
            border-color: #55B8A9;
            box-shadow: 0 0 0 4px rgba(85, 184, 169, .20);
            outline: none;
        }

        .select-wrapper:focus-within .select-icon {
            color: #159D91;
            transform: translateY(-50%) rotate(180deg);
        }

        .select-wrapper .form-select option {
            background-color: #FFFFFF;
            color: #145D55;
            font-size: 15px;
            font-weight: 500;
            padding: 12px;
        }

        .select-info {
            display: block;
            color: #C7EAE1;
            font-size: 12px;
            margin-top: 8px;
        }

    </style>

</head>


<body>


<div class="login-wrapper">


    <!-- =====================================
         BAGIAN KIRI: ILUSTRASI SEKOLAH
    ====================================== -->

    <div class="login-left">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div>
                <h4>SchoolCare</h4>
                <small>Sistem Informasi Akademik Sekolah</small>
            </div>
        </div>

        <div class="circle circle-one"></div>
        <div class="circle circle-two"></div>
        <div class="circle circle-three"></div>
        <div class="circle circle-four"></div>

        <div class="illustration-content">
            <div class="school-illustration">
                <svg viewBox="0 0 650 430" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="100" cy="75" rx="65" ry="25" fill="#FFFFFF"/>
                    <ellipse cx="550" cy="80" rx="65" ry="25" fill="#FFFFFF"/>
                    <circle cx="540" cy="55" r="32" fill="#F5CE70"/>
                    <ellipse cx="325" cy="375" rx="260" ry="18" fill="#C5DDCB"/>
                    <rect x="155" y="145" width="340" height="205" rx="18" fill="#FFFAF0"/>
                    <path d="M125 155 L325 45 L525 155 Z" fill="#0F766E"/>
                    <circle cx="325" cy="115" r="22" fill="#F5CE70"/>
                    <path d="M312 115 L325 104 L338 115 L325 126 Z" fill="#FFFFFF"/>
                    <rect x="290" y="245" width="70" height="105" rx="12" fill="#159D91"/>
                    <circle cx="347" cy="298" r="5" fill="#F5CE70"/>
                    <rect x="180" y="185" width="75" height="65" rx="8" fill="#A9D9D0"/>
                    <path d="M217 185 V250 M180 217 H255" stroke="#FFFFFF" stroke-width="6"/>
                    <rect x="395" y="185" width="75" height="65" rx="8" fill="#A9D9D0"/>
                    <path d="M432 185 V250 M395 217 H470" stroke="#FFFFFF" stroke-width="6"/>
                    <rect x="35" y="320" width="115" height="20" rx="5" fill="#F5CE70"/>
                    <rect x="45" y="295" width="115" height="20" rx="5" fill="#ED9DA6"/>
                    <rect x="55" y="270" width="115" height="20" rx="5" fill="#55B8A9"/>
                    <circle cx="115" cy="205" r="27" fill="#F4C49A"/>
                    <path d="M88 201 Q85 168 115 175 Q142 169 142 205 Q130 190 111 194 Z" fill="#49352F"/>
                    <rect x="88" y="235" width="54" height="85" rx="17" fill="#55B8A9"/>
                    <path d="M94 253 L65 290 M138 253 L163 283" stroke="#F4C49A" stroke-width="13" stroke-linecap="round"/>
                    <path d="M102 310 L88 355 M130 310 L147 355" stroke="#355D54" stroke-width="17" stroke-linecap="round"/>
                    <circle cx="535" cy="205" r="27" fill="#D99D73"/>
                    <path d="M508 201 Q510 168 539 176 Q560 180 561 205 Q543 192 508 190 Z" fill="#49352F"/>
                    <rect x="508" y="235" width="54" height="85" rx="17" fill="#F5CE70"/>
                    <path d="M514 253 L485 285 M558 253 L584 290" stroke="#D99D73" stroke-width="13" stroke-linecap="round"/>
                    <path d="M520 310 L505 355 M548 310 L565 355" stroke="#355D54" stroke-width="17" stroke-linecap="round"/>
                    <path d="M70 120 L78 138 L98 140 L83 153 L87 173 L70 162 L53 173 L57 153 L42 140 L62 138 Z" fill="#F5CE70"/>
                    <path d="M590 305 L597 321 L615 323 L602 335 L606 352 L590 342 L574 352 L578 335 L565 323 L583 321 Z" fill="#F5CE70"/>
                    <rect x="220" y="350" width="70" height="14" rx="4" fill="#ED9DA6"/>
                    <rect x="230" y="335" width="70" height="14" rx="4" fill="#55B8A9"/>
                    <circle cx="380" cy="365" r="9" fill="#ED9DA6"/>
                    <circle cx="398" cy="365" r="9" fill="#ED9DA6"/>
                    <circle cx="389" cy="352" r="9" fill="#ED9DA6"/>
                    <circle cx="389" cy="375" r="9" fill="#ED9DA6"/>
                    <circle cx="389" cy="365" r="6" fill="#F5CE70"/>
                </svg>
            </div>

            <h3>Belajar Jadi Lebih Menyenangkan!</h3>
            <p>Kelola nilai akademik, pantau perkembangan siswa, dan dukung perjalanan belajar mereka bersama SchoolCare.</p>
        </div>

    </div>



    <!-- =====================================
         BAGIAN KANAN: FORM LOGIN
    ====================================== -->

    <div class="login-right">

        <div class="right-circle right-circle-one"></div>
        <div class="right-circle right-circle-two"></div>

        <div class="login-content">

            <h1 class="login-title">LOGIN</h1>
            <p class="login-subtitle">Selamat datang di Sistem Informasi SchoolCare</p>

            <!-- PESAN ERROR -->
            <?php if ($pesanError): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= htmlspecialchars($pesanError) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>


            <!-- =================================
                 LOGIN ADMIN DAN GURU
            ================================== -->
            <div class="login-card">

                <div class="login-card-header">
                    <i class="bi bi-person-lock me-2"></i>
                    Login Admin & Guru
                </div>

                <form action="backend/auth/proses_login.php" method="POST">

                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="jenis_login" id="jenis_login" value="admin">
                           
                    <!-- PILIHAN LOGIN -->
                    <div class="mb-4">
                        <label class="form-label">Login Sebagai</label>
                        <div class="select-wrapper">
                            <select class="form-select" id="pilihan_login" onchange="ubahLogin()">
                                <option value="admin">Admin</option>
                                <option value="guru">Guru</option>
                            </select>
                            <i class="bi bi-chevron-down select-icon"></i>
                        </div>
                        <small class="select-info">Pilih jenis akun untuk melanjutkan login.</small>
                    </div>

                    <!-- USERNAME -->
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <!-- TOMBOL LOGIN -->
                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                    </button>

                </form>

            </div>


            <!-- =================================
                 LOGIN WALI MURID
            ================================== -->
            <div class="login-card">

                <h6 class="wali-title">
                    <i class="bi bi-people-fill me-2"></i>
                    Login Khusus Wali Murid
                </h6>

                <p class="login-info mb-3">
                    Silakan masuk menggunakan akun Wali Murid yang telah dibuat oleh Admin.
                </p>

                <form action="backend/auth/proses_login.php" method="POST">

                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="jenis_login" value="wali_murid">

                    <!-- USERNAME WALI MURID -->
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username wali murid" required>
                    </div>

                    <!-- PASSWORD WALI MURID -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <!-- TOMBOL LOGIN WALI -->
                    <button type="submit" class="btn-wali">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Login Wali Murid
                    </button>

                </form>

            </div>

            <!-- FOOTER -->
            <div class="footer">
                © 2026 SchoolCare - Sistem Informasi Nilai Akademik
            </div>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->
<script>
function ubahLogin() {
    const pilihan = document.getElementById("pilihan_login").value;
    document.getElementById("jenis_login").value = pilihan;
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>