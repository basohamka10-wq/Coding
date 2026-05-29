<?php

session_start();

include "config/koneksi.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'teknisi'){
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Teknisi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(99, 102, 241, 0.14), transparent 24%),
                        radial-gradient(circle at right center, rgba(59, 130, 246, 0.12), transparent 22%),
                        linear-gradient(135deg, #07111f 0%, #0d172c 100%);
            color: #e2e8f0;
            padding: 28px;
            position: relative;
            overflow-x: hidden;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 30px 100px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(10px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 34px 36px 0;
            gap: 18px;
            background: rgba(15, 23, 42, 0.92);
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        }

        .header-content {
            max-width: calc(100% - 200px);
        }

        .header h1 {
            font-size: clamp(2rem, 2.6vw, 3rem);
            color: #ffffff;
            margin-bottom: 10px;
        }

        .header p {
            color: #cbd5e1;
            font-size: 1rem;
            line-height: 1.8;
            max-width: 760px;
        }

        .logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 26px;
            border-radius: 999px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 20px 40px rgba(220, 38, 38, 0.2);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 50px rgba(220, 38, 38, 0.25);
            background: linear-gradient(135deg, #f43f5e 0%, #dc2626 100%);
        }

        .table-wrap {
            overflow-x: auto;
            padding: 28px 36px 36px;
            background: rgba(15, 23, 42, 0.82);
            border-radius: 28px;
            margin: 24px 0 28px;
            border: 1px solid rgba(148, 163, 184, 0.12);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
            background: transparent;
        }

        table th,
        table td {
            padding: 18px 16px;
            text-align: left;
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        }

        table thead th {
            color: #e2e8f0;
            font-weight: 700;
            background: rgba(30, 41, 59, 0.95);
            letter-spacing: 0.02em;
        }

        table tbody tr:hover {
            background: rgba(148, 163, 184, 0.08);
        }

        table tbody td {
            color: #cbd5e1;
        }

        table tbody tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.03);
        }

        table tbody tr:hover {
            background: rgba(99, 102, 241, 0.08);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .status-pending { background: rgba(248, 113, 113, 0.15); color: #fecaca; }
        .status-processing { background: rgba(59, 130, 246, 0.15); color: #bfdbfe; }
        .status-completed { background: rgba(34, 197, 94, 0.15); color: #bbf7d0; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(37, 99, 235, 0.3);
        }

        .table-wrap {
            overflow-x: auto;
            padding: 30px 36px 36px;
            background: rgba(15, 23, 42, 0.75);
            border-radius: 28px;
            margin: 24px 0 0;
            border: 1px solid rgba(148, 163, 184, 0.12);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
            background: transparent;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(37, 99, 235, 0.3);
        }

        .btn {
            display: block;
            margin-bottom: 8px;
        }

        .btn + .btn {
            margin-left: 0;
        }

        table tbody td small {
            color: #cbd5e1;
            font-size: 0.85rem;
            font-family: 'Courier New', monospace;
            word-break: break-word;
            display: block;
            max-width: 140px;
            white-space: normal;
            line-height: 1.4;
        }

        @media (max-width: 900px) {
            .table-wrap {
                padding: 0 24px 24px;
            }

            .header {
                padding: 28px 24px 0;
                flex-direction: column;
                align-items: stretch;
            }

            .header-content {
                max-width: 100%;
            }

            .logout {
                margin: 20px 0 0;
                width: fit-content;
            }
        }

        @media (max-width: 680px) {
            .container {
                border-radius: 24px;
            }

            .header h1 {
                font-size: 2rem;
            }

            table th,
            table td {
                padding: 14px 12px;
            }

            .btn {
                padding: 9px 16px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-content">
                <h1>Dashboard Teknisi</h1>
                <p>Kelola order masuk dan update status pekerjaan dengan cepat. Klik tombol aksi untuk mengambil atau menyelesaikan order.</p>
            </div>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Layanan</th>
                        <th>Alamat</th>
                        <th>Keluhan</th>
                        <th>No HP</th>
                        <th>Status</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($koneksi,
                        "SELECT orders.*, COALESCE(services.nama_service, 'Lainnya') AS nama_service
                        FROM orders
                        LEFT JOIN services
                        ON orders.service_id = services.id
                        ORDER BY orders.id DESC"
                    );
                    while($data = mysqli_fetch_array($query)){
                        $status = $data['status'];
                        $pillClass = 'status-pending';
                        if($status === 'Diproses') {
                            $pillClass = 'status-processing';
                        } elseif($status === 'Selesai') {
                            $pillClass = 'status-completed';
                        }
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($data['nama_service']); ?></td>
                        <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                        <td><?php echo htmlspecialchars($data['keluhan']); ?></td>
                        <td><?php echo htmlspecialchars($data['no_hp']); ?></td>
                        <td><span class="status-pill <?php echo $pillClass; ?>"><?php echo htmlspecialchars($status); ?></span></td>
                        <td style="max-width: 160px;">
                            <?php if(!empty($data['latitude']) && !empty($data['longitude'])) { ?>
                                <a class="btn" href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($data['latitude'] . ',' . $data['longitude']); ?>" target="_blank" style="margin-bottom: 0;">Google Maps</a>
                            <?php } else { ?>
                                <small style="color:#94a3b8;">-</small>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if($status == 'Pending'){ ?>
                                <a class="btn" href="ambil_order.php?id=<?php echo $data['id']; ?>">Ambil Order</a>
                            <?php } elseif($status == 'Diproses'){ ?>
                                <a class="btn" href="selesai_order.php?id=<?php echo $data['id']; ?>">Selesaikan</a>
                            <?php } else { ?>
                                <span style="color:#a3e635; font-weight:700;">Selesai</span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>