<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi Solusi</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f5f5f5;
        }

        nav{
            background:#0d6efd;
            padding:20px 50px;

            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            color:white;
            font-size:30px;
            font-weight:bold;
        }

        nav ul{
            display:flex;
            list-style:none;
        }

        nav ul li{
            margin-left:25px;
        }

        nav ul li a{
            color:white;
            text-decoration:none;
            font-size:18px;
        }

        /* HERO */

        .hero{
            min-height:90vh;

            display:flex;
            justify-content:center;
            align-items:center;

            padding:50px;
            gap:50px;
        }

        .hero-text{
            flex:1;
        }

        .hero-text h1{
            font-size:65px;
            color:#333;
            margin-bottom:20px;
        }

        .hero-text p{
            font-size:22px;
            color:#666;
            margin-bottom:30px;
        }

        .btn{
            display:inline-block;

            background:#0d6efd;
            color:white;

            padding:15px 35px;
            border-radius:10px;

            text-decoration:none;
            font-size:20px;
        }

        .btn:hover{
            background:#0b5ed7;
        }

        .hero-image{
            flex:1;
            text-align:center;
        }

        .hero-image img{
            width:100%;
            max-width:350px;
        }

        /* LAYANAN */

        .layanan{
            padding:80px 50px;
            background:white;
        }

        .layanan h2{
            text-align:center;
            font-size:40px;
            margin-bottom:50px;
            color:#333;
        }

        .card-container{

            display:flex;
            gap:30px;
            justify-content:center;
            flex-wrap:wrap;

        }

        .card{

            background:#f5f5f5;
            padding:30px;
            width:300px;

            border-radius:15px;

            box-shadow:0 5px 15px rgba(0,0,0,0.1);

            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-10px);
        }

        .card h3{
            margin-bottom:15px;
            color:#0d6efd;
        }

        .card p{
            color:#666;
            line-height:1.5;
        }

    </style>

</head>
<body>

    <!-- NAVBAR -->

    <nav>

        <div class="logo">
            Multi Solusi
        </div>

        <ul>
            <li><a href="">Home</a></li>
            <li><a href="">Layanan</a></li>
            <li><a href="">Kontak</a></li>
            <li><a href="">Login</a></li>
        </ul>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <div class="hero-text">

            <h1>
                Jasa Perbaikan Online
            </h1>

            <p>
                Pesan teknisi terpercaya kapan saja dan dimana saja
            </p>

            <a href="" class="btn">
                Pesan Sekarang
            </a>

        </div>

        <div class="hero-image">

            <img src="assets/img/teknisi.png">

        </div>

    </section>

    <!-- LAYANAN -->

    <section class="layanan">

        <h2>Layanan Kami</h2>

        <div class="card-container">

            <div class="card">
                <h3>Service AC</h3>
                <p>Perbaikan dan cuci AC profesional.</p>
            </div>

            <div class="card">
                <h3>Perbaikan Listrik</h3>
                <p>Instalasi dan perbaikan listrik rumah.</p>
            </div>

            <div class="card">
                <h3>Pengelasan</h3>
                <p>Jasa las pagar, kanopi, dan lainnya.</p>
            </div>

        </div>

    </section>

</body>
</html>