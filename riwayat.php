<?php

session_start();

include "config/koneksi.php";

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Multi Solusi</title>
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
            padding: 30px 20px;
            color: #111827;
        }

        .page-shell {
            max-width: 1180px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header h1 {
            color: white;
            font-size: clamp(2rem, 3vw, 2.8rem);
            font-weight: 700;
        }

        .header-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.28);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.95);
            color: #3b82f6;
        }

        .btn-pesan {
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: white;
            box-shadow: 0 12px 30px rgba(59, 130, 246, 0.25);
        }

        .btn-pesan:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 38px rgba(59, 130, 246, 0.3);
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 28px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.22);
            overflow-x: auto;
        }

        .container h2 {
            color: #111827;
            margin-bottom: 25px;
            font-size: 2rem;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .no-data i {
            font-size: 60px;
            margin-bottom: 20px;
            opacity: 0.55;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 860px;
        }

        table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px;
            text-align: left;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        table td {
            padding: 16px 18px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 0.95rem;
            color: #374151;
        }

        table tr:hover {
            background: #f8fafc;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        .status {
            padding: 8px 16px;
            border-radius: 999px;
            color: white;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .pending {
            background: #fb923c;
        }

        .selesai {
            background: #10b981;
        }

        .proses {
            background: #3b82f6;
        }

        .btn-upload {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 18px;
            border-radius: 14px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(102, 126, 234, 0.28);
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            border-radius: 18px;
            padding: 16px 20px;
            margin-bottom: 24px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .container {
                padding: 28px;
            }

            .header {
                flex-direction: column;
                text-align: center;
            }

            .header h1 {
                font-size: 2.1rem;
            }

            table {
                font-size: 0.85rem;
            }

            table th,
            table td {
                padding: 12px 10px;
            }

            .btn-upload {
                padding: 8px 14px;
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <!-- HEADER -->
        <div class="header">
            <h1>📋 Riwayat Pesanan</h1>
            <div class="header-buttons">
                <a href="customer_dashboard.php" class="btn btn-back">← Kembali</a>
                <a href="order.php" class="btn btn-pesan">+ Pesan Baru</a>
            </div>
        </div>

        <!-- CONTAINER -->
        <div class="container">
            <h2>Daftar Pesanan Anda</h2>
            <?php if(isset($_GET['review']) && $_GET['review'] === 'success'): ?>
                <div class="alert-success">Terima kasih atas penilaiannya.</div>
            <?php endif; ?>
            <?php
            $query = mysqli_query($koneksi,
                "SELECT orders.*, services.nama_service
                FROM orders
                JOIN services
                ON orders.service_id = services.id
                ORDER BY orders.id DESC"
            );
            if(mysqli_num_rows($query) > 0){
                $no = 1;
            ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Service</th>
                            <th>Alamat</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($data = mysqli_fetch_array($query)){ ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($data['nama_service']); ?></td>
                            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                            <td><?php echo htmlspecialchars($data['keluhan']); ?></td>
                            <td>
                                <?php
                                    $status = $data['status'];
                                    $statusClass = 'pending';
                                    if($status == 'Diproses') $statusClass = 'proses';
                                    if($status == 'Selesai') $statusClass = 'selesai';
                                ?>
                                <span class="status <?php echo $statusClass; ?>"><?php echo htmlspecialchars($status); ?></span>
                            </td>
                            <td>
                                <?php if(strtolower($data['status']) == 'pending'){ ?>
                                    <a class="btn-upload" href="#">Detail</a>
                                <?php } elseif(strtolower($data['status']) == 'selesai'){ ?>
                                    <a class="btn-upload" href="review.php?order_id=<?php echo $data['id']; ?>&teknisi_id=<?php echo $data['teknisi_id']; ?>">Beri Review</a>
                                <?php } else { ?>
                                    <span style="color:#6b7280; font-weight:600;">Lihat</span>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
                <div class="no-data">
                    <i class="fas fa-box-open"></i>
                    <p>Belum ada riwayat pesanan. Silakan buat pesanan terlebih dahulu.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>