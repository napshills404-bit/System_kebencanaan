<?php
session_start();

// PERBAIKAN 1: Sesuaikan role dengan 'masyarakat' (bukan 'user')
// PERBAIKAN 2: Jalur redirect dibetulkan ke '../../views/login.php'
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "masyarakat") {
    header("Location: ../../views/login.php");
    exit;
}

require_once "../../config/Database.php";

$db = new Database();
$conn = $db->connect();

// Ambil jumlah data bencana langsung via SQL Query
$queryBencana = $conn->query("SELECT COUNT(*) as total FROM bencana");
$rowBencana = $queryBencana->fetch_assoc();
$totalBencana = $rowBencana['total'] ?? 0;

// Ambil jumlah data mitigasi langsung via SQL Query
$queryMitigasi = $conn->query("SELECT COUNT(*) as total FROM mitigasi");
$rowMitigasi = $queryMitigasi->fetch_assoc();
$totalMitigasi = $rowMitigasi['total'] ?? 0;

$nama = isset($_SESSION["nama"]) ? $_SESSION["nama"] : "Masyarakat";
$inisial = strtoupper(substr($nama, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat - Sistem Kebencanaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; color: #1e293b; }
        .wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background: white; padding: 24px 16px; border-right: 1px solid #f1f5f9; display: flex; flex-direction: column; z-index: 100; }
        .logo { display: flex; gap: 12px; align-items: center; padding-bottom: 24px; padding-left: 8px; }
        .logo-icon { width: 42px; height: 42px; border-radius: 10px; background: #008074; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .logo h2 { font-size: 14px; font-weight: 700; color: #0f172a; }
        .logo p { color: #64748b; font-size: 12px; }
        .menu-title { margin: 24px 0 12px 12px; font-size: 11px; color: #64748b; font-weight: 600; letter-spacing: 0.05em; }
        .nav { display: flex; flex-direction: column; gap: 4px; }
        .nav a { text-decoration: none; color: #334155; padding: 12px 14px; border-radius: 10px; display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 500; transition: all 0.2s; }
        .nav a:hover { background: #f1f5f9; }
        .nav a.active { background: #008074; color: white; }
        .nav a.logout { margin-top: 12px; background: #fff1f2; color: #e11d48; }
        .main { margin-left: 260px; padding: 32px 40px; flex: 1; display: flex; flex-direction: column; background: #f8fafc; min-width: 0; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 36px; }
        .user-profile { display: flex; align-items: center; gap: 12px; }
        .avatar { width: 44px; height: 44px; border-radius: 50%; background: #008074; color: white; display: flex; justify-content: center; align-items: center; font-size: 16px; font-weight: 600; }
        .user-info .name { font-size: 14px; font-weight: 700; color: #0f172a; }
        .user-info .role { font-size: 12px; color: #64748b; }
        .hero { background: linear-gradient(135deg, #044e47, #008074); color: white; padding: 32px; border-radius: 16px; margin-bottom: 32px; }
        .hero h1 { font-size: 24px; font-weight: 800; margin-bottom: 6px; }
        .hero p { font-size: 14px; color: #cceae6; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .stat-card { background: white; padding: 24px; border-radius: 16px; border: 1px solid #f1f5f9; display: flex; flex-direction: column; gap: 4px; }
        .stat-card h2 { font-size: 28px; font-weight: 800; color: #0f172a; }
        .stat-card span { font-size: 13px; color: #64748b; font-weight: 500; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <div class="logo">
            <div class="logo-icon">🛡️</div>
            <div>
                <h2>Sistem Kebencanaan</h2>
                <p>Portal Masyarakat</p>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>
        <div class="nav">
            <a class="active" href="dashboard.php">Dashboard</a>
            <a href="map.php">Peta Bencana</a>
            <a href="mitigasi.php">Edukasi Mitigasi</a>
            <a href="lapor.php" style="background: #fff1f2; color: #e11d48; font-weight: 600;">🚨 Laporkan Bencana</a>
            <a class="logout" href="../../views/login.php">Keluar</a>
        </div>
    </div>

    <div class="main">
        <div class="top">
            <div></div>
            <div class="user-profile">
                <div class="avatar"><?= $inisial ?></div>
                <div class="user-info">
                    <div class="name"><?= htmlspecialchars($nama) ?></div>
                    <div class="role">Masyarakat Umum</div>
                </div>
            </div>
        </div>

        <div class="hero">
            <h1>Selamat Datang, <?= htmlspecialchars($nama) ?>!</h1>
            <p>Gunakan portal ini untuk memantau titik koordinat bencana serta membaca panduan edukasi tanggap darurat secara real-time.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card" style="border-left: 4px solid #008074;">
                <h2><?= $totalBencana ?></h2>
                <span>Total Kejadian Bencana</span>
            </div>
            <div class="stat-card" style="border-left: 4px solid #ea580c;">
                <h2><?= $totalMitigasi ?></h2>
                <span>Artikel Edukasi Mitigasi</span>
            </div>
        </div>

        <div style="background: white; padding: 24px; border-radius: 16px; border: 1px solid #e2e8f0;">
            <h3 style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">💡 Panduan Penggunaan Portal</h3>
            <p style="font-size: 14px; color: #475569; line-height: 1.6;">Silakan gunakan menu di bar samping kiri untuk berinteraksi dengan sistem. Anda dapat memantau visualisasi sebaran bencana lewat menu <b>Peta Bencana</b> atau segera mengirimkan laporan kejadian darurat di sekitar lingkungan Anda lewat menu <b>Laporkan Bencana</b>.</p>
        </div>
    </div>
</div>

</body>
</html>