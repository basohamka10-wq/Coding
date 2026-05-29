<?php

session_start();
include "config/koneksi.php";

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
}

/* TAMBAH LAYANAN */

if(isset($_POST['tambah'])){

    $nama = $_POST['nama_service'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $gambar);

    mysqli_query($koneksi,
    "INSERT INTO services
    (nama_service,deskripsi,harga,gambar)

    VALUES
    ('$nama','$deskripsi','$harga','$gambar')");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - Multi Solusi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #eef2ff 0%, #c7d2fe 100%);
            min-height: 100vh;
            padding: 28px;
            color: #111827;
        }

        .page-shell {
            max-width: 1180px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-size: clamp(2rem, 2.6vw, 2.6rem);
            color: #312e81;
        }

        .page-header p {
            color: #4b5563;
            max-width: 680px;
            line-height: 1.75;
        }

        .panel {
            background: white;
            border-radius: 28px;
            padding: 30px;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.12);
            margin-bottom: 28px;
        }

        .panel h2 {
            margin-bottom: 22px;
            color: #1d4ed8;
        }

        .field-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .field-grid textarea {
            grid-column: 1 / -1;
        }

        .input-group {
            display: grid;
            gap: 12px;
            margin-bottom: 18px;
        }

        .input-group label {
            color: #374151;
            font-weight: 600;
        }

        .input-group input,
        .input-group textarea {
            width: 100%;
            padding: 16px 18px;
            border: 1px solid #d1d5db;
            border-radius: 16px;
            background: #f8fafc;
            font-size: 0.95rem;
            color: #111827;
        }

        .input-group input[type="file"] {
            padding: 14px 12px;
            background: white;
        }

        .input-group textarea {
            min-height: 140px;
            resize: vertical;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 26px;
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 35px rgba(59, 130, 246, 0.25);
        }

        .button-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
            align-items: center;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 16px 24px;
            background: white;
            color: #1e3a8a;
            border: 1px solid #c7d2fe;
            border-radius: 14px;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(99, 102, 241, 0.15);
            background: #eef2ff;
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
            padding: 16px 18px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        table th {
            background: #4338ca;
            color: white;
            font-weight: 700;
        }

        table tbody tr:hover {
            background: rgba(99, 102, 241, 0.08);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.9rem;
            color: white;
        }

        .badge-edit {
            background: #2563eb;
        }

        .badge-delete {
            background: #f43f5e;
        }

        .action-list a {
            text-decoration: none;
            color: #4b5563;
            font-weight: 600;
            margin-right: 16px;
        }

        .service-image {
            max-width: 100px;
            border-radius: 14px;
            object-fit: cover;
            border: 1px solid #e5e7eb;
        }

        @media (max-width: 900px) {
            .field-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 18px;
            }

            .panel {
                padding: 24px;
            }

            table th,
            table td {
                padding: 14px 12px;
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <header class="page-header">
            <div>
                <h1>Kelola Layanan</h1>
                <p>Tambahkan layanan baru atau edit layanan yang sudah ada untuk ditampilkan ke pelanggan.</p>
            </div>
        </header>

        <section class="panel">
            <h2>Tambah Layanan</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="field-grid">
                    <div class="input-group">
                        <label for="nama_service">Nama Layanan</label>
                        <input type="text" id="nama_service" name="nama_service" placeholder="Masukkan nama layanan" required>
                    </div>
                    <div class="input-group">
                        <label for="harga">Harga</label>
                        <input type="number" id="harga" name="harga" placeholder="Masukkan harga" required>
                    </div>
                    <div class="input-group" style="grid-column: 1 / -1;">
                        <label for="deskripsi">Deskripsi Layanan</label>
                        <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsikan layanan" required></textarea>
                    </div>
                    <div class="input-group" style="grid-column: 1 / -1;">
                        <label for="gambar">Gambar Layanan</label>
                        <input type="file" id="gambar" name="gambar" required>
                    </div>
                </div>
                <div class="button-row">
                    <a href="admin_dashboard.php" class="btn-secondary">← Kembali</a>
                    <button type="submit" name="tambah" class="btn-primary">Tambah Layanan</button>
                </div>
            </form>
        </section>

        <section class="panel">
            <h2>Daftar Layanan</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Layanan</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM services");
                        while($data = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($data['nama_service']); ?></td>
                            <td><?php echo htmlspecialchars($data['deskripsi']); ?></td>
                            <td>Rp <?php echo htmlspecialchars($data['harga']); ?></td>
                            <td><img src="uploads/<?php echo $data['gambar']; ?>" alt="<?php echo htmlspecialchars($data['nama_service']); ?>" class="service-image"></td>
                            <td class="action-list">
                                <a class="badge badge-edit" href="edit_layanan.php?id=<?php echo $data['id']; ?>">Edit</a>
                                <a class="badge badge-delete" href="hapus_layanan.php?id=<?php echo $data['id']; ?>">Hapus</a>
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