<?php

session_start();

include "config/koneksi.php";

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
    exit;
}

$success = '';
$error = '';
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
$teknisi_id = isset($_GET['teknisi_id']) ? $_GET['teknisi_id'] : '';

if(isset($_POST['kirim'])){
    $order_id = $_POST['order_id'];
    $teknisi_id = $_POST['teknisi_id'];

    if(isset($_SESSION['id'])){
        $customer_id = $_SESSION['id'];
    } elseif(isset($_SESSION['nama'])) {
        $user_name = mysqli_real_escape_string($koneksi, $_SESSION['nama']);
        $user_query = mysqli_query($koneksi, "SELECT id FROM users WHERE nama='$user_name' LIMIT 1");
        if($user_data = mysqli_fetch_array($user_query)){
            $customer_id = $user_data['id'];
        } else {
            $error = 'Anda harus login untuk memberi review.';
        }
    } else {
        $error = 'Anda harus login untuk memberi review.';
    }

    $rating = $_POST['rating'];
    $komentar = $_POST['komentar'];

    if(empty($error)){
        mysqli_query($koneksi,
        "INSERT INTO reviews(
        order_id,
        teknisi_id,
        customer_id,
        rating,
        komentar
        )
        VALUES(
        '$order_id',
        '$teknisi_id',
        '$customer_id',
        '$rating',
        '$komentar'
        )
        ");

        header("Location: riwayat.php?review=success");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Teknisi</title>
    <style>
        body {
            margin: 0;
            font-family: 'Inter', system-ui, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #111827;
        }
        .card {
            width: min(100%, 520px);
            background: white;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.12);
        }
        h1 {
            margin-bottom: 16px;
            font-size: 2rem;
        }
        .message {
            margin-bottom: 20px;
            padding: 14px 18px;
            border-radius: 16px;
            font-weight: 600;
        }
        .success {
            background: #d1fae5;
            color: #065f46;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
        }
        .input-group {
            margin-bottom: 18px;
        }
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
        }
        select,
        textarea,
        input[type="text"] {
            width: 100%;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #d1d5db;
            background: #f8fafc;
            font-size: 1rem;
            color: #111827;
        }
        textarea {
            min-height: 140px;
            resize: vertical;
        }
        .btn {
            width: 100%;
            padding: 16px;
            border-radius: 14px;
            border: none;
            background: linear-gradient(135deg, #2563eb 0%, #4338ca 100%);
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(37, 99, 235, 0.24);
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Beri Review</h1>
        <?php if(!empty($success)): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if(!empty($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">
            <input type="hidden" name="teknisi_id" value="<?php echo htmlspecialchars($teknisi_id); ?>">

            <div class="input-group">
                <label for="rating">Rating</label>
                <select id="rating" name="rating" required>
                    <option value="5">⭐⭐⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                    <option value="2">⭐⭐</option>
                    <option value="1">⭐</option>
                </select>
            </div>

            <div class="input-group">
                <label for="komentar">Ulasan</label>
                <textarea id="komentar" name="komentar" placeholder="Tulis ulasan" required></textarea>
            </div>

            <button class="btn" name="kirim" type="submit">Kirim Review</button>
        </form>
    </div>
</body>
</html>