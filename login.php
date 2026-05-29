<?php

session_start();

include "config/koneksi.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi,
    "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'");

    $data = mysqli_fetch_array($query);

    if($data){

        if($data['role'] == 'teknisi' && isset($data['status'])){
            if($data['status'] == 'pending'){
                echo "<script>alert('Teknisi belum divalidasi admin.')</script>";
                exit;
            }
            if($data['status'] == 'ditolak'){
                echo "<script>alert('Pendaftaran teknisi ditolak admin.')</script>";
                exit;
            }
        }

        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['id'] = $data['id'];

        if($data['role'] == 'admin'){

            header("Location: admin_dashboard.php");
            exit;

        }elseif($data['role'] == 'teknisi'){

            header("Location: teknisi_dashboard.php");
            exit;

        }else{

            header("Location: customer_dashboard.php");
            exit;

        }

    }else{

        echo "<script>alert('Email atau Password salah')</script>";

    }

}

// show special text when redirected after successful registration
$showDaftarSekarang = isset($_GET['registered']) && $_GET['registered'] == '1';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Multi Solusi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }

        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at top left, rgba(99, 102, 241, 0.3), transparent 30%),
                        linear-gradient(135deg, #6366f1 0%, #2563eb 100%);
            color: #111827;
            padding: 20px;
        }

        .login-panel {
            width: min(420px, 100%);
            background: rgba(255, 255, 255, 0.96);
            border-radius: 32px;
            padding: 36px 34px;
            box-shadow: 0 32px 80px rgba(15, 23, 42, 0.18);
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        .login-panel h1 {
            font-size: 2.2rem;
            color: #1d4ed8;
            margin-bottom: 16px;
            text-align: center;
        }

        .login-panel p {
            color: #475569;
            text-align: center;
            margin-bottom: 28px;
            line-height: 1.75;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 600;
        }

        .input-group input {
            width: 100%;
            padding: 16px 18px;
            border-radius: 16px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 1rem;
            color: #111827;
        }

        .btn {
            width: 100%;
            background: linear-gradient(135deg, #4338ca 0%, #2563eb 100%);
            color: white;
            border: none;
            padding: 16px 18px;
            border-radius: 16px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 18px 40px rgba(37, 99, 235, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 45px rgba(37, 99, 235, 0.3);
        }

        .register {
            margin-top: 24px;
            text-align: center;
            color: #475569;
            font-size: 0.95rem;
        }

        .register a {
            color: #4338ca;
            text-decoration: none;
            font-weight: 700;
        }

        @media (max-width: 500px) {
            .login-panel {
                padding: 28px 22px;
            }

            .login-panel h1 {
                font-size: 1.9rem;
            }

            .input-group input {
                padding: 14px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="login-panel">
        <h1>Masuk ke Multi Solusi</h1>
        <p>Masukkan email dan password untuk mulai mengelola layanan atau melihat pesanan Anda.</p>

        <?php if(!empty($showDaftarSekarang)){
            echo '<script>alert("Registrasi berhasil. Silakan login.")</script>';
        } ?>

        <form method="POST">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button class="btn" name="login">Login</button>
        </form>

        <div class="register">
            Belum punya akun? <a href="register.php"><?php echo ($showDaftarSekarang ? 'Daftar sekarang' : 'Register'); ?></a>
        </div>
    </div>
</body>
</html>