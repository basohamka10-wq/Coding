<?php

session_start();

include "config/koneksi.php";

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
}

/* SIMPAN ORDER */

if(isset($_POST['pesan'])){

    $user_id = isset($_SESSION['id']) ? $_SESSION['id'] : 1;

    $service_id = mysqli_real_escape_string($koneksi, $_POST['service_id']);

    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);
    $no_hp = isset($_POST['no_hp']) ? mysqli_real_escape_string($koneksi, $_POST['no_hp']) : '';
    $latitude = isset($_POST['latitude']) ? mysqli_real_escape_string($koneksi, $_POST['latitude']) : '';
    $longitude = isset($_POST['longitude']) ? mysqli_real_escape_string($koneksi, $_POST['longitude']) : '';

    $service_name = 'Layanan Custom';

    // Jika pilih "Lainnya", simpan custom service ke keluhan
    if($service_id === 'lainnya'){
        $custom_service = $_POST['custom_service'];
        $service_name = $custom_service;
        $keluhan = "Layanan Lainnya: " . $custom_service . "\n" . $keluhan;
        $service_id = 0; // Set service_id ke 0 untuk custom service
    } else {
        // Ambil nama service dari database
        $service_query = mysqli_query($koneksi, "SELECT nama_service FROM services WHERE id='$service_id'");
        $service_data = mysqli_fetch_array($service_query);
        $service_name = $service_data['nama_service'];
    }

    mysqli_query($koneksi,

    "INSERT INTO orders
    (user_id,no_hp,service_id,alamat,keluhan,status,latitude,longitude)

    VALUES
    ('$user_id','$no_hp','$service_id',
    '$alamat','$keluhan','Pending','$latitude','$longitude')"

    );

    // Buat pesan WhatsApp dengan detail pesanan
    $wa_message = "Halo Admin,%0A%0ASaya ingin memesan jasa%0A%0ALayanan: " . urlencode($service_name) . "%0AAlamat: " . urlencode($alamat) . "%0AKeterangan: " . urlencode($keluhan) . "%0A" . urlencode('No HP: ' . $no_hp) . "%0A" . urlencode('Latitude: ' . $latitude) . "%0A" . urlencode('Longitude: ' . $longitude) . "%0A%0ATerimakasih.,";
    
    // Redirect ke WhatsApp setelah simpan
    header("Location: https://wa.me/6285298035500?text=" . $wa_message);
    exit;

}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Jasa - Multi Solusi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: 600;
            transition: 0.3s;
        }

        .header a:hover {
            opacity: 0.8;
        }

        .container {
            max-width: 700px;
            width: 100%;
            background: white;
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease;
            margin-top: 60px;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #999;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .form-group label i {
            margin-right: 10px;
            color: #667eea;
            font-size: 18px;
        }

        select,
        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s ease;
        }

        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea05 0%, #764ba205 100%);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .toggle-field {
            background: linear-gradient(135deg, #f093fb05 0%, #f5576c05 100%);
            border: 2px dashed #f093fb !important;
            padding: 15px;
            border-radius: 12px;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        button {
            flex: 1;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-back {
            background: #f0f0f0;
            color: #333;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .btn-back:hover {
            background: #e0e0e0;
        }

        .info-text {
            background: linear-gradient(135deg, #667eea05 0%, #764ba205 100%);
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #555;
            line-height: 1.6;
        }

        .info-text i {
            color: #667eea;
            margin-right: 10px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
                margin-top: 70px;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .button-group {
                flex-direction: column;
            }

            select,
            textarea {
                font-size: 16px;
            }

            .header {
                padding: 12px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <a href="customer_dashboard.php">← Kembali</a>
        <h2 style="color: white; margin: 0;">🛠️ Pesan Jasa</h2>
        <a href="riwayat.php">📋 Riwayat</a>
    </div>

    <!-- CONTAINER -->
    <div class="container">
        <div class="form-header">
            <h1>📝 Formulir Pesanan</h1>
            <p>Isi data lengkap untuk pesanan Anda</p>
        </div>

        <div class="info-text">
            <i class="fas fa-info-circle"></i>
            Setelah submit, Anda akan diarahkan ke WhatsApp untuk confirm pesanan dengan admin.
        </div>

        <form method="POST">
            <!-- LAYANAN -->
            <div class="form-group">
                <label for="service_id">
                    <i class="fas fa-concierge-bell"></i>
                    Pilih Layanan
                </label>
                <select name="service_id" id="service_id" onchange="toggleCustomService()" required>
                    <option value="">-- Pilih Layanan --</option>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM services");
                    while($data = mysqli_fetch_array($query)){
                    ?>
                    <option value="<?php echo $data['id']; ?>">
                        <?php echo htmlspecialchars($data['nama_service']); ?>
                    </option>
                    <?php } ?>
                    <option value="lainnya">➕ Lainnya (Custom)</option>
                </select>
            </div>

            <!-- CUSTOM SERVICE (HIDDEN BY DEFAULT) -->
            <div class="form-group">
                <textarea
                    id="custom_service"
                    name="custom_service"
                    placeholder="📌 Jelaskan kebutuhan Anda secara detail"
                    style="display:none;"
                    class="toggle-field"></textarea>
            </div>

            <!-- ALAMAT -->
            <div class="form-group">
                <label for="alamat">
                    <i class="fas fa-map-marker-alt"></i>
                    Alamat Lengkap
                </label>
                <textarea
                    id="alamat"
                    name="alamat"
                    placeholder="📍 Masukkan alamat rumah/kantor Anda"
                    required></textarea>
            </div>

            <!-- KETERANGAN -->
            <div class="form-group">
                <label for="keluhan">
                    <i class="fas fa-comment-dots"></i>
                    Keterangan / Keluhan
                </label>
                <textarea
                    id="keluhan"
                    name="keluhan"
                    placeholder="🔧 Jelaskan masalah atau kerusakan yang perlu diperbaiki"
                    required></textarea>
            </div>

            <!-- NOMOR HP -->
            <div class="form-group">
                <label for="no_hp">
                    <i class="fas fa-phone"></i>
                    Nomor HP
                </label>
                <input type="tel" id="no_hp" name="no_hp" placeholder="0812xxxxxxx" required />
            </div>

            <!-- LOKASI GPS -->
            <div class="form-group">
                <label for="latitude">
                    <i class="fas fa-map-pin"></i>
                    Latitude
                </label>
                <input type="text" id="latitude" name="latitude" placeholder="Latitude" />
            </div>

            <div class="form-group">
                <label for="longitude">
                    <i class="fas fa-map-pin"></i>
                    Longitude
                </label>
                <input type="text" id="longitude" name="longitude" placeholder="Longitude" />
            </div>

            <div class="form-group">
                <button type="button" class="btn-back" onclick="getLocation()">Ambil Lokasi Saya</button>
            </div>

            <!-- BUTTONS -->
            <div class="button-group">
                <button type="button" class="btn-back" onclick="window.location.href='customer_dashboard.php'">
                    ← Batal
                </button>
                <button type="submit" name="pesan" class="btn-submit">
                    ✓ Pesan & Chat WhatsApp
                </button>
            </div>
        </form>
    </div>

    <script>
    function toggleCustomService(){
        const serviceId = document.getElementById('service_id').value;
        const customService = document.getElementById('custom_service');
        
        if(serviceId === 'lainnya'){
            customService.style.display = 'block';
            customService.required = true;
            customService.focus();
        } else {
            customService.style.display = 'none';
            customService.required = false;
        }
    }

    // Validasi form sebelum submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const serviceId = document.getElementById('service_id').value;
        const alamat = document.getElementById('alamat').value.trim();
        const keluhan = document.getElementById('keluhan').value.trim();
        const customService = document.getElementById('custom_service').value.trim();

        if(!serviceId) {
            e.preventDefault();
            alert('⚠️ Pilih layanan terlebih dahulu!');
            return;
        }

        if(serviceId === 'lainnya' && !customService) {
            e.preventDefault();
            alert('⚠️ Jelaskan kebutuhan Anda untuk opsi "Lainnya"!');
            return;
        }

        if(!alamat) {
            e.preventDefault();
            alert('⚠️ Alamat tidak boleh kosong!');
            return;
        }

        if(!keluhan) {
            e.preventDefault();
            alert('⚠️ Keterangan/keluhan tidak boleh kosong!');
            return;
        }

        const noHp = document.getElementById('no_hp').value.trim();
        if(!noHp) {
            e.preventDefault();
            alert('⚠️ Nomor HP wajib diisi!');
            return;
        }
    });

    function getLocation(){
        if(navigator.geolocation){
            navigator.geolocation.getCurrentPosition(
                function(position){
                    document.getElementById("latitude").value = position.coords.latitude;
                    document.getElementById("longitude").value = position.coords.longitude;
                },
                function(error){
                    alert('Tidak bisa mendapatkan lokasi. Pastikan izin lokasi telah diberikan.');
                }
            );
        } else {
            alert('Geolocation tidak didukung oleh browser Anda.');
        }
    }
    </script>

</body>
</html>