<?php

include "config/koneksi.php";

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = isset($_POST['role']) ? $_POST['role'] : 'customer';

    if(!in_array($role, ['customer', 'teknisi'])){
        $role = 'customer';
    }

    $no_hp = isset($_POST['no_hp']) ? $_POST['no_hp'] : '';
    $alamat = isset($_POST['alamat']) ? $_POST['alamat'] : '';
    $keahlian = isset($_POST['keahlian']) ? $_POST['keahlian'] : '';
    $pengalaman = isset($_POST['pengalaman']) ? $_POST['pengalaman'] : '';

    $foto_ktp = '';
    $foto_profile = '';

    if(isset($_FILES['foto_ktp']) && $_FILES['foto_ktp']['error'] === 0){
        $foto_ktp = time() . '_ktp_' . basename($_FILES['foto_ktp']['name']);
        move_uploaded_file($_FILES['foto_ktp']['tmp_name'], 'uploads/' . $foto_ktp);
    }

    if(isset($_FILES['foto_profile']) && $_FILES['foto_profile']['error'] === 0){
        $foto_profile = time() . '_profile_' . basename($_FILES['foto_profile']['name']);
        move_uploaded_file($_FILES['foto_profile']['tmp_name'], 'uploads/' . $foto_profile);
    }

    $query = mysqli_query($koneksi,
    "INSERT INTO users(nama,email,password,role,status,no_hp,alamat,keahlian,pengalaman,foto_ktp,foto_profil)
    VALUES('$nama','$email','$password','$role','pending','$no_hp','$alamat','$keahlian','$pengalaman','$foto_ktp','$foto_profile')");

    if($query){
        header("Location: login.php?registered=1");
        exit;
    }else{
        echo "<script>alert('Register gagal')</script>";
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Multi Solusi</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{

            background:#f5f5f5;

            min-height:100vh;

            display:flex;
            justify-content:center;
            align-items:flex-start;
            padding:24px 16px;
        }

        .register-box{

            background:white;

            width:100%;
            max-width:450px;

            padding:40px;

            border-radius:20px;

            box-shadow:0 5px 20px rgba(0,0,0,0.1);
            margin: 20px 0;

        }

        .register-box h1{

            text-align:center;
            margin-bottom:30px;
            color:#0d6efd;

        }

        .input-group{

            margin-bottom:20px;

        }

        .input-group label{

            display:block;
            margin-bottom:8px;
            color:#333;

        }

        .input-group input,
        .input-group textarea,
        .input-group select {

            width:100%;
            padding:15px;

            border:1px solid #ccc;
            border-radius:10px;

            font-size:16px;

        }

        .input-group textarea {
            min-height:120px;
            resize: vertical;
        }

        .input-group input,
        .input-group textarea,
        .input-group select {
            width:100%;
            padding:14px 16px;
            border:1px solid #d1d5db;
            border-radius:14px;
            background:#f8fbff;
            color:#1f2937;
            font-size:15px;
            transition:border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-group input:focus,
        .input-group textarea:focus,
        .input-group select:focus {
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 4px rgba(59,130,246,0.15);
            background:#ffffff;
        }

        .btn{
            width:100%;
            background:#2563eb;
            color:white;
            border:none;
            padding:16px 18px;
            border-radius:14px;
            font-size:17px;
            font-weight:700;
            cursor:pointer;
            box-shadow:0 16px 28px rgba(37,99,235,0.18);
            transition:transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn:hover{
            transform:translateY(-2px);
            background:#1d4ed8;
            box-shadow:0 20px 34px rgba(37,99,235,0.22);
        }

        .login{
            text-align:center;
            margin-top:24px;
        }

        .login a{

            color:#0d6efd;
            text-decoration:none;

        }

    </style>

</head>
<body>

    <div class="register-box">

        <h1>Daftar</h1>

        <form method="POST" enctype="multipart/form-data">

            <div class="input-group">

                <label>Nama Lengkap</label>

                <input type="text" name="nama" placeholder="Masukkan nama" required>

            </div>

            <div class="input-group">

                <label>Email</label>

                <input type="email" name="email" placeholder="Masukkan email" required>

            </div>

            <div class="input-group">

                <label>Password</label>

                <input type="password" name="password" placeholder="Masukkan password" required>

            </div>

            <div class="input-group">

                <label>Mendaftar sebagai?</label>

                <select id="role-select" name="role" required>
                    <option value="customer">Customer</option>
                    <option value="teknisi">Teknisi</option>
                </select>

            </div>

            <div id="teknisi-fields" style="display:none;">
                <div class="input-group">
                    <input type="text" id="no_hp" name="no_hp" placeholder="Masukkan nomor HP">
                </div>

                <div class="input-group">
                    <textarea id="alamat" name="alamat" placeholder="Masukkan alamat"></textarea>
                </div>

                <div class="input-group">
                    <input type="text" id="keahlian" name="keahlian" placeholder="Contoh: AC, Las, Listrik">
                </div>

                <div class="input-group">
                    <textarea id="pengalaman" name="pengalaman" placeholder="Ceritakan pengalaman kerja"></textarea>
                </div>

                <div class="input-group">
                    <label>Upload Foto KTP</label>
                    <input type="file" id="foto_ktp" name="foto_ktp">
                </div>

                <div class="input-group">
                    <label>Upload Foto Profile</label>
                    <input type="file" id="foto_profile" name="foto_profile">
                </div>
            </div>

            <button class="btn" name="register">
                Daftar
            </button>

        </form>

        <div class="login">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </div>

    </div>

    <script>
        const roleSelect = document.getElementById('role-select');
        const teknisiFields = document.getElementById('teknisi-fields');
        const teknisiInputs = ['no_hp', 'alamat', 'keahlian', 'pengalaman', 'foto_ktp', 'foto_profile'];

        function updateFormFields() {
            const isTeknisi = roleSelect.value === 'teknisi';
            teknisiFields.style.display = isTeknisi ? 'block' : 'none';

            teknisiInputs.forEach(function(name) {
                const field = document.getElementById(name);
                if (field) {
                    if (isTeknisi) {
                        if (field.tagName.toLowerCase() === 'input' || field.tagName.toLowerCase() === 'textarea') {
                            field.required = true;
                        }
                    } else {
                        field.required = false;
                    }
                }
            });
        }

        roleSelect.addEventListener('change', updateFormFields);
        updateFormFields();
    </script>
</body>
</html>