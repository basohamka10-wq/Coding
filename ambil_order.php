<?php

session_start();

include "config/koneksi.php";

if($_SESSION['role'] != 'teknisi'){
    header("Location: login.php");
}

$id = $_GET['id'];

$teknisi_id = $_SESSION['id'];

/* UPDATE ORDER */

mysqli_query($koneksi,

"UPDATE orders SET

teknisi_id='$teknisi_id',
status='Diproses'

WHERE id='$id'

");

header("Location: teknisi_dashboard.php");

?>