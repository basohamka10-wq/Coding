<?php

include "config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi,
"SELECT * FROM services WHERE id='$id'");

$data = mysqli_fetch_array($query);

/* UPDATE */

if(isset($_POST['update'])){

    $nama = $_POST['nama_service'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi,
    "UPDATE services SET

    nama_service='$nama',
    deskripsi='$deskripsi',
    harga='$harga'

    WHERE id='$id'
    ");

    header("Location: layanan.php");

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Layanan</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f5f5f5;
            padding:30px;
        }

        .container{

            background:white;

            max-width:600px;

            margin:auto;

            padding:30px;

            border-radius:15px;

            box-shadow:0 5px 15px rgba(0,0,0,0.1);

        }

        h1{
            margin-bottom:20px;
            color:#0d6efd;
        }

        input, textarea{

            width:100%;

            padding:15px;

            margin-bottom:15px;

            border:1px solid #ccc;
            border-radius:10px;

        }

        button{

            background:#0d6efd;
            color:white;

            border:none;

            padding:15px 30px;

            border-radius:10px;

            cursor:pointer;

        }

    </style>

</head>
<body>

    <div class="container">

        <h1>Edit Layanan</h1>

        <form method="POST">

            <input type="text"
            name="nama_service"

            value="<?php echo $data['nama_service']; ?>">

            <textarea
            name="deskripsi"><?php echo $data['deskripsi']; ?></textarea>

            <input type="number"
            name="harga"

            value="<?php echo $data['harga']; ?>">

            <button name="update">
                Update Layanan
            </button>

        </form>

    </div>

</body>
</html>
