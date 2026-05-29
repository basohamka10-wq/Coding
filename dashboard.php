<?php

session_start();

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a 0%, #4f46e5 100%);
            color: #1f2937;
            overflow-x: hidden;
        }

        .page-shell {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            padding: 32px 24px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px);
            border-right: 1px solid rgba(255, 255, 255, 0.12);
        }

        .brand {
            margin-bottom: 40px;
        }

        .brand h2 {
            color: #ffffff;
            font-size: 2rem;
            letter-spacing: -0.03em;
        }

        .sidebar nav ul {
            list-style: none;
            margin-top: 28px;
            display: grid;
            gap: 18px;
        }

        .sidebar nav a {
            display: block;
            padding: 16px 18px;
            border-radius: 18px;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.92);
            transition: background 0.25s ease, transform 0.25s ease;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: rgba(255, 255, 255, 0.16);
            transform: translateX(4px);
        }

        .main {
            padding: 32px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 32px;
            background: rgba(255, 255, 255, 0.92);
            border-radius: 28px;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.18);
            margin-bottom: 30px;
        }

        .topbar .page-title {
            display: grid;
            gap: 10px;
        }

        .topbar .page-title h1 {
            font-size: clamp(2rem, 2.5vw, 2.8rem);
            color: #111827;
        }

        .topbar .page-title p {
            color: #4b5563;
            max-width: 640px;
            line-height: 1.75;
        }

        .theme-toggle {
            border: none;
            background: linear-gradient(135deg, #4338ca 0%, #2563eb 100%);
            color: white;
            padding: 14px 22px;
            border-radius: 18px;
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 18px 40px rgba(37, 99, 235, 0.25);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            margin-bottom: 30px;
        }

        .summary-card {
            padding: 28px;
            background: rgba(255, 255, 255, 0.94);
            border-radius: 24px;
            box-shadow: 0 20px 55px rgba(15, 23, 42, 0.1);
        }

        .summary-card h2 {
            font-size: 1.1rem;
            color: #4b5563;
            margin-bottom: 14px;
            letter-spacing: 0.02em;
        }

        .summary-card p {
            font-size: 2.4rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .action-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 220px;
            padding: 28px;
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(99, 102, 241, 0.15), rgba(59, 130, 246, 0.08));
            border: 1px solid rgba(99, 102, 241, 0.16);
            color: #111827;
            text-decoration: none;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .action-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.14);
        }

        .action-card h3 {
            font-size: 1.25rem;
            margin-bottom: 12px;
        }

        .action-card p {
            color: #4b5563;
            line-height: 1.8;
        }

        .logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: fit-content;
            padding: 16px 28px;
            border-radius: 999px;
            background: #ef4444;
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        body.dark {
            background: #0f172a;
            color: #e2e8f0;
        }

        body.dark .sidebar {
            background: rgba(15, 23, 42, 0.92);
        }

        body.dark .sidebar nav a,
        body.dark .brand h2 {
            color: #e2e8f0;
        }

        body.dark .topbar,
        body.dark .summary-card,
        body.dark .action-card {
            background: rgba(15, 23, 42, 0.9);
            color: #e2e8f0;
        }

        body.dark .topbar .page-title p,
        body.dark .summary-card h2,
        body.dark .action-card p {
            color: #cbd5e1;
        }

        body.dark .theme-toggle {
            background: linear-gradient(135deg, #7c3aed 0%, #2563eb 100%);
        }

        @media (max-width: 1080px) {
            .page-shell {
                grid-template-columns: 1fr;
            }

            .summary-grid,
            .quick-actions {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 720px) {
            .topbar {
                flex-direction: column;
                align-items: stretch;
            }

            .summary-grid,
            .quick-actions {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: relative;
                height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand">
                <h2>Multi Solusi</h2>
            </div>
            <nav>
                <ul>
                    <li><a class="active" href="#">Dashboard</a></li>
                    <li><a href="order.php">Pesanan</a></li>
                    <li><a href="layanan.php">Layanan</a></li>
                    <li><a href="#">Profil</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main">
            <header class="topbar">
                <div class="page-title">
                    <p class="eyebrow">Dashboard Utama</p>
                    <h1>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?></h1>
                    <p>Kelola order dan pantau keberlangsungan layanan dari satu tampilan yang bersih dan cepat.</p>
                </div>
                <button class="theme-toggle" onclick="darkMode()">🌙 Mode Gelap</button>
            </header>

            <section class="summary-grid">
                <article class="summary-card">
                    <h2>Total Pesanan</h2>
                    <p>10</p>
                </article>
                <article class="summary-card">
                    <h2>Total Layanan</h2>
                    <p>5</p>
                </article>
                <article class="summary-card">
                    <h2>Status</h2>
                    <p>Aktif</p>
                </article>
            </section>

            <section class="quick-actions">
                <a class="action-card" href="order.php">
                    <div>
                        <h3>Pesan Jasa</h3>
                        <p>Buat pesanan baru dengan mudah dan segera hubungi admin melalui WhatsApp untuk konfirmasi.</p>
                    </div>
                </a>
                <a class="action-card" href="riwayat.php">
                    <div>
                        <h3>Riwayat Pesanan</h3>
                        <p>Telusuri status pesanan sebelumnya dan periksa detail layanan Anda kapan saja.</p>
                    </div>
                </a>
                <a class="action-card" href="layanan.php">
                    <div>
                        <h3>Kelola Layanan</h3>
                        <p>Lihat daftar layanan yang tersedia dan pilih paket yang paling sesuai untuk kebutuhan Anda.</p>
                    </div>
                </a>
            </section>

            <a href="logout.php" class="logout">Logout</a>
        </main>
    </div>

    <script>
        function darkMode(){
            document.body.classList.toggle('dark');
            const btn = document.querySelector('.theme-toggle');
            btn.textContent = document.body.classList.contains('dark') ? '☀️ Mode Terang' : '🌙 Mode Gelap';
        }
    </script>
</body>
</html>