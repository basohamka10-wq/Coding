<?php

session_start();
include "config/koneksi.php";

if(!isset($_SESSION['role']) || !isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$userId = $_SESSION['id'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

function redirect_with_message(string $url, array $params = []): void {
    if(count($params) > 0){
        $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($params);
    }
    header("Location: $url");
    exit;
}

function sanitize_filename(string $filename): string {
    $filename = basename($filename);
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $name = pathinfo($filename, PATHINFO_FILENAME);
    $name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $name);
    $ext = preg_replace('/[^A-Za-z0-9]/', '', $ext);
    $ext = strtolower($ext);
    if($ext === ''){
        $ext = 'jpg';
    }
    return substr($name, 0, 80) . '_' . time() . '.' . $ext;
}

if(isset($_POST['upload'])){
    $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    if(!$order_id){
        redirect_with_message('upload_pembayaran.php', ['error' => 'Order tidak ditemukan']);
    }

    $where = $role === 'customer' ? "AND user_id='$userId'" : '';
    $check = mysqli_query($koneksi, "SELECT id FROM orders WHERE id='$order_id' $where LIMIT 1");
    if(!$check || mysqli_num_rows($check) === 0){
        redirect_with_message('upload_pembayaran.php', ['error' => 'Order tidak valid']);
    }

    if(!isset($_FILES['bukti']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK){
        redirect_with_message('upload_pembayaran.php?id=' . $order_id, ['error' => 'Pilih file bukti terlebih dahulu']);
    }

    $safeName = sanitize_filename($_FILES['bukti']['name']);
    $target = __DIR__ . "/uploads/" . $safeName;

    if(!move_uploaded_file($_FILES['bukti']['tmp_name'], $target)){
        redirect_with_message('upload_pembayaran.php?id=' . $order_id, ['error' => 'Upload file gagal']);
    }

    $gambar = mysqli_real_escape_string($koneksi, $safeName);
    mysqli_query($koneksi, "UPDATE orders SET bukti_pembayaran='$gambar' WHERE id='$order_id'");

    redirect_with_message('upload_pembayaran.php', ['id' => $order_id, 'success' => 1]);
}

if(isset($_POST['delete'])){
    $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    if(!$order_id){
        redirect_with_message('upload_pembayaran.php', ['error' => 'Order tidak ditemukan']);
    }

    $where = $role === 'customer' ? "AND user_id='$userId'" : '';
    $check = mysqli_query($koneksi, "SELECT bukti_pembayaran FROM orders WHERE id='$order_id' $where LIMIT 1");
    $row = $check ? mysqli_fetch_assoc($check) : null;

    if($row && $row['bukti_pembayaran']){
        $filePath = __DIR__ . "/uploads/" . $row['bukti_pembayaran'];
        if(file_exists($filePath)){
            unlink($filePath);
        }
        mysqli_query($koneksi, "UPDATE orders SET bukti_pembayaran='' WHERE id='$order_id'");
    }

    redirect_with_message('upload_pembayaran.php', ['id' => $order_id, 'deleted' => 1]);
}

$order = null;
$orderList = [];

if($id){
    $where = $role === 'customer' ? "AND orders.user_id='$userId'" : '';
    $queryOrder = mysqli_query($koneksi,
        "SELECT orders.*, services.nama_service, users.nama AS customer_name
        FROM orders
        LEFT JOIN services ON orders.service_id = services.id
        LEFT JOIN users ON orders.user_id = users.id
        WHERE orders.id='$id' $where
        LIMIT 1"
    );
    if($queryOrder && mysqli_num_rows($queryOrder) > 0){
        $order = mysqli_fetch_assoc($queryOrder);
    }
}

if(!$id || !$order){
    if($role === 'admin'){
        $queryOrders = mysqli_query($koneksi,
            "SELECT orders.*, services.nama_service, users.nama AS customer_name
            FROM orders
            LEFT JOIN services ON orders.service_id = services.id
            LEFT JOIN users ON orders.user_id = users.id
            ORDER BY orders.id DESC"
        );
    } else {
        $queryOrders = mysqli_query($koneksi,
            "SELECT orders.*, services.nama_service
            FROM orders
            LEFT JOIN services ON orders.service_id = services.id
            WHERE orders.user_id='$userId'
            ORDER BY orders.id DESC"
        );
    }

    if($queryOrders){
        while($row = mysqli_fetch_assoc($queryOrders)){
            $orderList[] = $row;
        }
    }
}

$success = isset($_GET['success']);
$deleted = isset($_GET['deleted']);
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Pembayaran</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }
        body{
            background:#f5f5f5;
            padding:30px;
        }
        .container{
            max-width:900px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }
        h1{
            margin-bottom:20px;
            color:#0d6efd;
        }
        .message {
            padding:15px 18px;
            margin-bottom:20px;
            border-radius:12px;
            font-weight:600;
        }
        .message-success { background:#d1fae5; color:#064e3b; }
        .message-error { background:#fee2e2; color:#991b1b; }
        .button-row {
            display:flex;
            gap:10px;
            flex-wrap:wrap;
            margin-bottom:20px;
        }
        .btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:12px 20px;
            border-radius:10px;
            text-decoration:none;
            font-weight:700;
            cursor:pointer;
            border:1px solid transparent;
        }
        .btn-primary { background:#0d6efd; color:white; }
        .btn-secondary { background:#f3f4f6; color:#111827; border-color:#cbd5e1; }
        .btn-danger { background:#ef4444; color:white; }
        .btn-upload { background:#2563eb; color:white; }
        .order-preview {
            margin-bottom:24px;
            padding:18px;
            border:1px solid #e5e7eb;
            border-radius:12px;
            background:#f8fafc;
        }
        .order-preview p { margin-bottom:8px; }
        .preview-image {
            max-width:240px;
            display:block;
            margin-top:16px;
            border-radius:12px;
            border:1px solid #e5e7eb;
        }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; min-width:760px; }
        th, td { padding:14px 16px; border-bottom:1px solid #e5e7eb; text-align:left; }
        th { background:#0d6efd; color:white; }
        tr:hover { background:#eff6ff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="button-row">
            <a class="btn btn-secondary" href="<?php echo $role === 'admin' ? 'admin_dashboard.php' : 'riwayat.php'; ?>">← Kembali</a>
        </div>
        <h1>Upload Bukti Pembayaran</h1>

        <?php if($success): ?>
            <div class="message message-success">Bukti pembayaran berhasil diunggah.</div>
        <?php endif; ?>
        <?php if($deleted): ?>
            <div class="message message-success">Bukti pembayaran berhasil dihapus.</div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="message message-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if($order): ?>
            <div class="order-preview">
                <p><strong>ID Order:</strong> #<?php echo htmlspecialchars($order['id']); ?></p>
                <p><strong>Service:</strong> <?php echo htmlspecialchars($order['nama_service'] ?? '-'); ?></p>
                <?php if($role === 'admin'): ?>
                    <p><strong>Pelanggan:</strong> <?php echo htmlspecialchars($order['customer_name'] ?? '-'); ?></p>
                <?php endif; ?>
                <p><strong>Alamat:</strong> <?php echo htmlspecialchars($order['alamat']); ?></p>
                <p><strong>Keluhan:</strong> <?php echo htmlspecialchars($order['keluhan']); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
                <?php if($order['bukti_pembayaran']): ?>
                    <p><strong>Bukti saat ini:</strong></p>
                    <img class="preview-image" src="uploads/<?php echo htmlspecialchars($order['bukti_pembayaran']); ?>" alt="Bukti Pembayaran">
                <?php else: ?>
                    <p><strong>Bukti saat ini:</strong> Belum diunggah.</p>
                <?php endif; ?>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
                <input type="file" name="bukti" required>
                <button type="submit" name="upload" class="btn btn-primary">Upload Bukti</button>
                <?php if($order['bukti_pembayaran']): ?>
                    <button type="submit" name="delete" class="btn btn-danger">Hapus Bukti</button>
                <?php endif; ?>
            </form>
        <?php else: ?>
            <p>Silakan pilih order untuk mengunggah bukti pembayaran.</p>
            <?php if(count($orderList) > 0): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <?php if($role === 'admin'): ?><th>Pelanggan</th><?php endif; ?>
                                <th>Service</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th>Bukti</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($orderList as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <?php if($role === 'admin'): ?><td><?php echo htmlspecialchars($row['customer_name']); ?></td><?php endif; ?>
                                <td><?php echo htmlspecialchars($row['nama_service'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                <td><?php echo htmlspecialchars($row['status']); ?></td>
                                <td><?php echo $row['bukti_pembayaran'] ? 'Sudah' : 'Belum'; ?></td>
                                <td><a class="btn btn-upload" href="upload_pembayaran.php?id=<?php echo htmlspecialchars($row['id']); ?>">Pilih</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>Tidak ada order yang tersedia.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
