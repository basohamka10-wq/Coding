<?php

session_start();

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #2f80ed 0%, #1e3a8a 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .dashboard-wrap {
            width: min(100%, 980px);
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 32px;
            backdrop-filter: blur(18px);
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.35);
            overflow: hidden;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 40px 36px;
            background: linear-gradient(180deg, rgba(255,255,255,0.16), rgba(255,255,255,0.04));
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            gap: 24px;
        }

        .hero h1 {
            font-size: clamp(2rem, 3vw, 3rem);
            letter-spacing: -0.04em;
            margin-bottom: 12px;
        }

        .hero p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            max-width: 620px;
            line-height: 1.75;
        }

        .hero-panel {
            max-width: 760px;
        }

        .greeting {
            margin-top: 24px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.08);
            padding: 16px 20px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .greeting span {
            font-weight: 600;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 22px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.16);
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.28);
        }

        .hero-actions .logout {
            margin: 0;
        }

        .button-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            padding: 32px 36px 40px;
        }

        .card-link {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 180px;
            padding: 26px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            color: #ffffff;
            text-decoration: none;
            transition: transform 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
        }

        .card-link:hover {
            transform: translateY(-6px);
            background: rgba(255, 255, 255, 0.18);
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.18);
        }

        .card-link h2 {
            font-size: 1.25rem;
            margin-bottom: 12px;
        }

        .card-link p {
            color: rgba(255, 255, 255, 0.72);
            line-height: 1.7;
        }

        .logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 24px;
            width: fit-content;
            background: rgba(243, 63, 63, 0.95);
            border-radius: 999px;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.16);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .logout:hover {
            transform: translateY(-2px);
            background: #ff4757;
        }

        @media (max-width: 880px) {
            .button-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 16px;
            }

            .hero,
            .button-grid {
                padding-left: 24px;
                padding-right: 24px;
            }

            .button-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-wrap">
        <section class="hero">
            <div class="hero-panel">
                <h1>Dashboard Admin</h1>
                <p>Selamat datang kembali, admin. Kelola layanan, pesanan, dan data pelanggan dengan cepat dari satu tampilan yang bersih dan informatif.</p>
                <div class="greeting">
                    <span>Hai, <?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                </div>
            </div>
            <div class="hero-actions">
                <a class="logout" href="logout.php">Logout</a>
            </div>
        </section>

        <section class="button-grid">
            <a class="card-link" href="layanan.php">
                <div>
                    <h2>Kelola Layanan</h2>
                    <p>Tambahkan, edit, atau hapus layanan yang tersedia untuk pelanggan Anda.</p>
                </div>
            </a>

            <a class="card-link" href="kelola_order.php">
                <div>
                    <h2>Kelola Order</h2>
                    <p>Lihat semua pesanan masuk, perbarui status, dan pantau layanan yang sedang berjalan.</p>
                </div>
            </a>

            <a class="card-link" href="upload_pembayaran.php">
                <div>
                    <h2>Upload Pembayaran</h2>
                    <p>Kelola bukti pembayaran pelanggan dan konfirmasi transaksi secara instan.</p>
                </div>
            </a>

            <a class="card-link" href="validasi_teknisi.php">
                <div>
                    <h2>Validasi Teknisi</h2>
                    <p>Approve atau tolak teknisi yang mendaftar agar hanya teknisi valid yang bisa login.</p>
                </div>
            </a>
        </section>

    </div>
</body>
</html>