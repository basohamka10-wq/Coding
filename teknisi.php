<?php

session_start();
include "config/koneksi.php";

$id_teknisi = isset($_GET['id_teknisi']) ? $_GET['id_teknisi'] : '';

$rating = mysqli_query($koneksi,
    "SELECT AVG(rating) as rata
    FROM reviews
    WHERE teknisi_id='$id_teknisi'"
);
$r = mysqli_fetch_array($rating);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Teknisi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            margin: 0;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }
        .card {
            width: min(100%, 520px);
            background: white;
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
            padding: 32px;
        }
        h1 {
            margin: 0 0 16px;
            font-size: 2rem;
            color: #111827;
        }
        .rating {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            color: #111827;
            font-weight: 700;
        }
        .stars {
            color: #f59e0b;
        }
        .note {
            margin-top: 16px;
            color: #4b5563;
            line-height: 1.7;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Rating Teknisi</h1>
        <div class="rating">
            <span class="stars">⭐</span>
            <span><?php echo round($r['rata'] ?: 0, 1); ?></span>
        </div>
        <p class="note">Nilai ini dihitung dari semua review customer untuk teknisi ini.</p>
    </div>
</body>
</html>
