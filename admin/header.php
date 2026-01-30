<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
  header("location:../index.php?pesan=belum_login");
  exit();
}

$halaman = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAPPY LAUNDRY - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>

    <style>
    :root {
        --primary-blue: #3399dd;
        --soft-blue: #5db6ff;
        --dark-text: #2c3e50;
        --accent-gold: #FFD700;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
        color: var(--dark-text);
        line-height: 1.6;
    }

    /* Navbar Styling */
    .navbar-inverse {
        background-color: white;
        border: none;
        border-bottom: 1px solid #eee;
        padding: 10px 0;
        margin-bottom: 0;
    }

    .navbar-inverse .navbar-brand {
        color: var(--primary-blue) !important;
        font-weight: 800;
        font-size: 20px;
    }

    .navbar-inverse .navbar-nav > li > a {
        color: #666 !important;
        font-weight: 500;
        transition: all 0.3s;
    }

    .navbar-inverse .navbar-nav > li > a:hover,
    .navbar-inverse .navbar-nav > li.active > a {
        color: var(--primary-blue) !important;
        background: transparent !important;
    }

    /* Hero Section Professional Layout */
    .hero-section {
        background: linear-gradient(135deg, #3399dd 0%, #5db6ff 100%);
        height: 550px;
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
    }

    .hero-wrapper {
        display: flex;
        width: 100%;
        height: 100%;
        align-items: center;
    }

    /* Bagian Kiri: Tulisan */
    .hero-text-content {
        flex: 1;
        padding: 0 80px;
        color: white;
        z-index: 5;
    }

    .hero-badge {
        background: rgba(255, 255, 255, 0.2);
        padding: 6px 15px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: inline-block;
        margin-bottom: 25px;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 20px;
    }

    .hero-title span {
        color: var(--accent-gold);
    }

    .hero-description {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 500px;
        margin-bottom: 40px;
    }

    /* Bagian Kanan: Gambar dengan Efek Blur Gradient */
    .hero-image-content {
        flex: 1;
        height: 100%;
        position: relative;
    }

    .hero-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        -webkit-mask-image: linear-gradient(to right, transparent 0%, black 40%);
        mask-image: linear-gradient(to right, transparent 0%, black 40%);
    }

    /* Button Styling */
    .btn-group-custom {
        display: flex;
        gap: 15px;
    }

    .btn-main {
        padding: 14px 30px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-gold {
        background-color: var(--accent-gold);
        color: #333;
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .btn-gold:hover {
        transform: translateY(-3px);
        background-color: #f1cc00;
        color: #333;
        text-decoration: none;
    }

    .btn-outline {
        border: 2px solid rgba(255, 255, 255, 0.4);
        color: white;
    }

    .btn-outline:hover {
        background: white;
        color: var(--primary-blue);
        text-decoration: none;
    }

    /* Section Content Styling */
    .content-container {
        padding: 60px 0;
        min-height: 400px;
    }

    /* Animations */
    .fade-up {
        animation: fadeUp 0.8s ease-out forwards;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fadeInRow {
        animation: fadeInUp 0.5s ease-out forwards;
        opacity: 0;
    }

    /* Responsivitas */
    @media (max-width: 992px) {
        .hero-section { height: auto; padding: 60px 0; }
        .hero-image-content { display: none; }
        .hero-text-content { padding: 0 30px; text-align: center; }
        .hero-description { margin: 0 auto 40px; }
        .btn-group-custom { justify-content: center; }
        .hero-title { font-size: 2.8rem; }
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-inverse">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php">HAPPY LAUNDRY</a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="<?= $halaman == 'index.php' ? 'active' : '' ?>"><a href="index.php">Dashboard</a></li>
                    <li class="<?= $halaman == 'pelanggan.php' ? 'active' : '' ?>"><a href="pelanggan.php">Pelanggan</a></li>
                    <li class="<?= $halaman == 'transaksi.php' ? 'active' : '' ?>"><a href="transaksi.php">Transaksi</a></li>
                    <li class="<?= $halaman == 'laporan.php' ? 'active' : '' ?>"><a href="laporan.php">Laporan</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li><p class="navbar-text">Halo, <b><?= $_SESSION['username'] ?></b></p></li>
                    <li><a href="logout.php" style="color: #e74c3c !important;"><i class="glyphicon glyphicon-log-out"></i></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <?php if ($halaman == "index.php") { ?>
    <section class="hero-section">
        <div class="hero-wrapper">
            <div class="hero-text-content fade-up">
                <div class="hero-badge">Administrator Panel v2.0</div>
                <h1 class="hero-title">Perawatan<br><span>Profesional</span> Untuk<br>Pakaian Anda.</h1>
                <p class="hero-description">
                    Sistem manajemen laundry cerdas untuk membantu Anda memantau setiap transaksi, 
                    mengelola data pelanggan, dan melihat laporan keuangan secara akurat.
                </p>
                <div class="btn-group-custom">
                    <a href="transaksi.php" class="btn-main btn-gold">
                        <i class="glyphicon glyphicon-plus"></i> Transaksi Baru
                    </a>
                    <a href="laporan.php" class="btn-main btn-outline">
                        Analisis Laporan
                    </a>
                </div>
            </div>

            <div class="hero-image-content">
                <img src="https://images.unsplash.com/photo-1545173168-9f1947eebb7f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                     alt="Laundry Service" class="hero-img">
            </div>
        </div>
    </section>
    <?php } ?>

    <div class="container content-container">