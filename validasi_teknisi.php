<?php

session_start();

include "config/koneksi.php";

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

    if($aksi == 'approve'){
        mysqli_query($koneksi,
        "UPDATE users SET
        status='approved'
        WHERE id='$id'");
    }

    if($aksi == 'tolak'){
        mysqli_query($koneksi,
        "UPDATE users SET
        status='ditolak'
        WHERE id='$id'");
    }

    header("Location: validasi_teknisi.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Teknisi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }
        body {
            min-height: 100vh;
            background: #eef2ff;
            padding: 28px;
            color: #0f172a;
        }
        .page-shell {
            max-width: 1180px;
            margin: 0 auto;
        }
        .panel {
            background: white;
            border-radius: 28px;
            padding: 32px;
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.12);
        }
        .panel h1 {
            margin-bottom: 16px;
            color: #3730a3;
            font-size: clamp(2rem, 2.5vw, 2.6rem);
        }
        .panel p {
            color: #475569;
            margin-bottom: 24px;
            max-width: 720px;
            line-height: 1.75;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 860px;
        }
        table th,
        table td {
            padding: 18px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        table th {
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: white;
            font-weight: 700;
        }
        table tbody tr:hover {
            background: rgba(99, 102, 241, 0.08);
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 10px 16px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.9rem;
            color: white;
        }
        .status-pending {
            background: #f97316;
        }
        .status-diproses {
            background: #2563eb;
        }
        .status-selesai {
            background: #16a34a;
        }
        .status-ditolak {
            background: #ef4444;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            padding: 12px 22px;
            border-radius: 999px;
            background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
            color: white;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 38px rgba(67, 56, 202, 0.28);
        }
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            border-radius: 999px;
            background: white;
            color: #4338ca;
            text-decoration: none;
            font-weight: 700;
            border: 1px solid #c7d2fe;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(99, 102, 241, 0.18);
            background: #eef2ff;
        }
        .header-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 18px;
            align-items: center;
            margin-bottom: 16px;
        }
        @media (max-width: 900px) {
            .panel {
                padding: 24px;
            }
            table th,
            table td {
                padding: 14px 12px;
            }
        }
        @media (max-width: 680px) {
            body {
                padding: 18px;
            }
            table {
                min-width: 720px;
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <section class="panel">
            <div class="header-actions">
                <h1>Validasi Teknisi</h1>
                <a class="btn-secondary" href="admin_dashboard.php">← Kembali</a>
            </div>
            <p>Validasi teknisi dengan cepat. Approve atau tolak teknisi yang mendaftar agar hanya teknisi valid yang bisa login.</p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

<?php
$query = mysqli_query($koneksi,
"SELECT * FROM users
WHERE role='teknisi'");

while($data = mysqli_fetch_array($query)){
?>
                        <tr>
                            <td><?php echo htmlspecialchars($data['nama']); ?></td>
                            <td><?php echo htmlspecialchars($data['email']); ?></td>
                            <td><?php echo htmlspecialchars(!empty($data['no_hp']) ? $data['no_hp'] : '-'); ?></td>
                            <td>
                                <?php if($data['status'] == 'pending'){ ?>
                                    <span class="status-pill status-pending">pending</span>
                                <?php } elseif($data['status'] == 'approved') { ?>
                                    <span class="status-pill status-selesai">approved</span>
                                <?php } else { ?>
                                    <span class="status-pill status-ditolak">ditolak</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if($data['status'] == 'pending'){ ?>
                                    <a class="btn-action" href="validasi_teknisi.php?id=<?php echo $data['id']; ?>&aksi=approve">Approve</a>
                                    <a class="btn-action" href="validasi_teknisi.php?id=<?php echo $data['id']; ?>&aksi=tolak">Tolak</a>
                                <?php } elseif($data['status'] == 'approved') { ?>
                                    <span class="text-muted">Approved</span>
                                <?php } else { ?>
                                    <span class="text-muted">Ditolak</span>
                                <?php } ?>
                            </td>
                        </tr>
<?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>
