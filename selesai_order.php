<?php

session_start();

include "config/koneksi.php";

if($_SESSION['role'] != 'teknisi'){
    header("Location: login.php");
}

$id = $_GET['id'];

/* UPDATE STATUS */

mysqli_query($koneksi,

"UPDATE orders SET

status='Selesai'

WHERE id='$id'

");

header("Location: teknisi_dashboard.php");

?>