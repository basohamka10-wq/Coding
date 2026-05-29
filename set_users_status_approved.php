<?php

include "config/koneksi.php";

// Jalankan sekali saja untuk mengupdate semua user lama menjadi approved
$result = mysqli_query($koneksi,
    "UPDATE users SET status='approved' WHERE status IS NULL OR status='' OR status!='approved'");

if($result){
    echo "Semua user lama telah diupdate menjadi approved.";
} else {
    echo "Gagal update status: " . mysqli_error($koneksi);
}
