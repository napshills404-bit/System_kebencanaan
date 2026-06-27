<?php
// 1. AKTIFKAN SESSION PHP
session_start();

// 2. PROTEKSI AKSES: Hanya izinkan role 'masyarakat' yang bisa masuk
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "masyarakat") {
    header("Location: ../../views/login.php");
    exit;
}

require_once "../../config/Database.php";
require_once "../../models/Bencana.php";
require_once "../../models/Mitigasi.php";

$db = new Database();
$conn = $db->connect();

// Ambil data bencana aktif
$bencana = new Bencana($conn);
$dataBencana = $bencana->tampilSemua();

// Ambil data mitigasi terupdate
$mitigasi = new Mitigasi($conn);
$dataMitigasi = $mitigasi->tampilSemua();

// Mengambil nama pengguna dari session login
$nama = isset($_SESSION["nama"]) ? $_SESSION["nama"] : "Masyarakat";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Informasi Kebencanaan Masyarakat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8fafc;
            color: #1e293b;
        }

        /* --- NAVBAR --- */
        nav {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: #0f172a;
            font-size: 18px;
        }

        .nav-logo-icon {
            background: #008074;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #475569;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: #008074;
        }

        .btn-lapor {
            background: #e11d48;
            color: white !important;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600 !important;
            box-shadow: 0 4px 6px -1px rgba(225, 29, 72, 0.2);
            transition: background 0.2s !important;
        }

        .btn-lapor:hover {
            background: #be123c;
        }

        /* --- HERO BANNER --- */
        .hero {
            background: linear-gradient(135deg, #044e47, #008074);
            color: white;
            padding: 80px 8%;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 16px;
        }

        .hero p {
            font-size: 18px;
            color: #cceae6;
            max-width: 600px;
            margin: 0 auto 32px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 16px;
        }

        .btn-primary {
            background: #e11d48;
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            backdrop-filter: blur(4px);
        }

        /* --- CONTAINER UTAMA --- */
        .container {
            padding: 60px 8%;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* --- GRID BENCANA AKTIF --- */
        .grid-bencana {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 60px;
        }

        .card-bencana {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: relative;
        }

        .badge-status {
            position: absolute;
            top: 24px;
            right: 24px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-status.darurat { background: #ffe4e6; color: #e11d48; }
        .badge-status.siaga { background: #fff7ed; color: #ea580c; }
        .badge-status.selesai { background: #f0fdf4; color: #16a34a; }

        .card-bencana .jenis {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .card-bencana .lokasi {
            font-size: 14px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .card-bencana .deskripsi {
            font-size: 14px;
            color: #475569;
            line-height: 1.5;
            margin-top: 4px;
        }

        .card-bencana .waktu {
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            padding-top: 12px;
            margin-top: 8px;
        }

        /* --- GRID MITIGASI --- */
        .grid-mitigasi {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 24px;
        }

        .card-mitigasi {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .card-mitigasi h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .card-mitigasi p {
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
            white-space: pre-line;
        }

        /* --- FOOTER --- */
        footer {
            background: white;
            text-align: center;
            padding: 30px;
            color: #64748b;
            font-size: 14px;
            border-top: 1px solid #e2e8f0;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-logo">
            <div class="nav-logo-icon">🛡️</div>
            Sistem Kebencanaan
        </div>
        <div class="nav-links">
            <a class="active" href="home.php">Beranda</a>
            <a href="map.php">Peta Bencana</a>
            <a href="mitigasi.php">Edukasi Mitigasi</a>
            <a class="btn-lapor" href="lapor.php">🚨 Laporkan Kejadian</a>
            <a href="../../views/login.php" style="color: #e11d48; margin-left: 10px;">Keluar</a>
        </div>
    </nav>

    <div class="hero">
        <h1>Selamat Datang, <?= htmlspecialchars($nama) ?>!</h1>
        <p>Dapatkan informasi kondisi kebencanaan terkini secara akurat dan pelajari panduan tanggap darurat untuk keselamatan bersama.</p>
        <div class="hero-buttons">
            <a class="btn-primary" href="lapor.php">Buat Laporan Darurat</a>
            <a class="btn-secondary" href="#situasi">Lihat Situasi Terkini</a>
        </div>
    </div>

    <div class="container" id="situasi">
        
        <div class="section-title">
            <span style="font-size: 24px;">📍</span> Situasi Bencana Wilayah Terkini
        </div>
        
        <div class="grid-bencana">
            <?php if($dataBencana->num_rows > 0): ?>
                <?php while($row = $dataBencana->fetch_assoc()): ?>
                <div class="card-bencana">
                    <span class="badge-status <?= strtolower($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span>
                    <div class="jenis"><?= htmlspecialchars($row['jenis_bencana']) ?></div>
                    <div class="lokasi">
                        📍 <?= htmlspecialchars($row['lokasi']) ?>
                    </div>
                    <div class="deskripsi"><?= htmlspecialchars($row['deskripsi']) ?></div>
                    <div class="waktu">Diterbitkan pada: <?= htmlspecialchars($row['tanggal']) ?></div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color: #64748b; font-style: italic;">Saat ini tidak ada laporan kejadian bencana aktif.</p>
            <?php endif; ?>
        </div>

        <div class="section-title" style="margin-top: 40px;">
            <span style="font-size: 24px;">📚</span> Panduan & Edukasi Mitigasi Terbaru
        </div>

        <div class="grid-mitigasi">
            <?php if($dataMitigasi->num_rows > 0): ?>
                <?php while($row = $dataMitigasi->fetch_assoc()): ?>
                <div class="card-mitigasi">
                    <h3><?= htmlspecialchars($row['judul']) ?></h3>
                    <p><?= htmlspecialchars($row['isi']) ?></p>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color: #64748b; font-style: italic;">Belum ada panduan edukasi mitigasi yang diterbitkan.</p>
            <?php endif; ?>
        </div>

    </div>

    <footer>
        &copy; 2026 Sistem Kebencanaan. Seluruh hak cipta dilindungi.
    </footer>

</body>
</html>