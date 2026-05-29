<?php

session_start();

if($_SESSION['role'] != 'customer'){
    header("Location: login.php");
}

include "config/koneksi.php";

// Ambil data statistik
$user_id = $_SESSION['id'];

// Pesanan Aktif (Pending dan Diproses)
$pesanan_aktif = 0;
$query_aktif = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM orders WHERE user_id='$user_id' AND (status='Pending' OR status='Diproses')");
$data_aktif = mysqli_fetch_assoc($query_aktif);
$pesanan_aktif = $data_aktif['total'];

// Layanan Tersedia
$layanan_tersedia = 0;
$query_layanan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM services");
$data_layanan = mysqli_fetch_assoc($query_layanan);
$layanan_tersedia = $data_layanan['total'];

// Status Akun (dari user role)
$status_akun = isset($_SESSION['role']) ? 'Aktif' : 'Tidak Aktif';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Multi Solusi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 24px;
            color: #111827;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            padding: 22px 30px;
            border-radius: 24px;
            margin-bottom: 32px;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .navbar h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
        }

        .navbar-buttons {
            display: flex;
            gap: 12px;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
            color: white;
            padding: 14px 26px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 16px 40px rgba(245, 87, 108, 0.25);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 28px;
            margin-bottom: 36px;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.14);
        }

        .welcome-card h2 {
            color: #111827;
            font-size: clamp(2rem, 3vw, 2.6rem);
            margin-bottom: 12px;
        }

        .welcome-card p {
            color: #4b5563;
            font-size: 18px;
            margin-bottom: 18px;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            border-radius: 999px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 28px;
            border-radius: 24px;
            border: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }

        .stat-card h3 {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 16px;
        }

        .stat-card p {
            font-size: 2rem;
            color: #111827;
            font-weight: 700;
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 24px;
            text-align: center;
            border: 1px solid rgba(15, 23, 42, 0.06);
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 60px rgba(15, 23, 42, 0.15);
        }

        .menu-card i {
            font-size: 48px;
            margin-bottom: 22px;
            display: block;
        }

        .menu-card.order i {
            color: #4f46e5;
        }

        .menu-card.history i {
            color: #ec4899;
        }

        .menu-card h3 {
            font-size: 1.5rem;
            margin-bottom: 14px;
        }

        .menu-card p {
            color: #6b7280;
            line-height: 1.8;
            font-size: 0.98rem;
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .navbar-buttons {
                justify-content: center;
            }

            .welcome-card,
            .menu-card {
                padding: 30px;
            }

            .menu-card i {
                font-size: 42px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🏢 Multi Solusi</h1>
        <a href="logout.php" class="logout-btn">🚪 Logout</a>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>👋 Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?></h2>
            <p>Kelola pesanan jasa Anda dengan lancar dan lihat status terkini dari semua order.</p>
            <div class="role-badge">👤 <?php echo htmlspecialchars($_SESSION['role']); ?></div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Pesanan Aktif</h3>
                <p><?php echo $pesanan_aktif; ?></p>
            </div>
            <div class="stat-card">
                <h3>Layanan Tersedia</h3>
                <p><?php echo $layanan_tersedia; ?></p>
            </div>
            <div class="stat-card">
                <h3>Status Akun</h3>
                <p><?php echo $status_akun; ?></p>
            </div>
        </div>

        <div class="grid-container">
            <a href="order.php" class="menu-card order">
                <i class="fas fa-shopping-cart"></i>
                <h3>Pesan Jasa</h3>
                <p>Pesan layanan baru dengan cepat dan langsung koordinasi via WhatsApp.</p>
            </a>
            <a href="riwayat.php" class="menu-card history">
                <i class="fas fa-history"></i>
                <h3>Riwayat Pesanan</h3>
                <p>Lihat detail pesanan sebelumnya dan cek status update terbaru.</p>
            </a>
        </div>
    </div>
</body>
</html>