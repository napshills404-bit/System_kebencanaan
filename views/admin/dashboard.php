<?php
session_start();

if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "admin"
) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/Database.php";
$db = new Database();
$conn = $db->connect();

// =========================================================
// QUERY HITUNG STATISTIK REAL-TIME (DARI DATABASE)
// =========================================================

// 1. Hitung Total Kejadian Bencana Resmi
$queryTotalBencana = $conn->query("SELECT COUNT(*) as total FROM bencana");
$rowTotalBencana = $queryTotalBencana->fetch_assoc();
$totalBencana = $rowTotalBencana['total'] ?? 0;

// 2. Hitung Laporan Masuk (Total semua data)
$queryLaporanMasuk = $conn->query("SELECT COUNT(*) as total FROM bencana");
$rowLaporanMasuk = $queryLaporanMasuk->fetch_assoc();
$laporanMasuk = $rowLaporanMasuk['total'] ?? 0;

// 3. Hitung Laporan Terverifikasi (Hanya yang statusnya 'aman', 'siaga', atau 'waspada')
$queryTerverifikasi = $conn->query("SELECT COUNT(*) as total FROM bencana WHERE status IN ('aman', 'siaga', 'waspada')");
$rowTerverifikasi = $queryTerverifikasi->fetch_assoc();
$laporanTerverifikasi = $rowTerverifikasi['total'] ?? 0;

// 4. QUERY LONCENG NOTIFIKASI
$queryCountNotif = $conn->query("SELECT COUNT(*) as total FROM bencana");
$rowCountNotif = $queryCountNotif->fetch_assoc();
$jumlahNotifikasi = $rowCountNotif['total'] ?? 0;

// 5. QUERY LIST POPOVER LONCENG (3 TERBARU)
$dataNotifDropdown = $conn->query("SELECT * FROM bencana ORDER BY id DESC LIMIT 3");

$nama = $_SESSION["nama"];
$inisial = strtoupper(substr($nama, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Kebencanaan</title>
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
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            background: white;
            padding: 24px 16px;
            border-right: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            z-index: 999;
        }

        .logo {
            display: flex;
            gap: 12px;
            align-items: center;
            padding-bottom: 24px;
            padding-left: 8px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #005953;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo h2 {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .logo p {
            color: #64748b;
            font-size: 12px;
        }

        .menu-title {
            margin: 24px 0 12px 12px;
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        .nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav a {
            text-decoration: none;
            color: #334155;
            padding: 12px 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav a:hover {
            background: #f1f5f9;
        }

        .nav a.active {
            background: #008074;
            color: white;
        }

        .nav a.logout {
            margin-top: 12px;
            background: #fff1f2;
            color: #e11d48;
        }

        .nav a.logout:hover {
            background: #ffe4e6;
        }

        /* --- MAIN CONTENT --- */
        .main {
            margin-left: 260px;
            padding: 32px 40px;
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        /* Efek Toggle Sidebar Hilang/Sembunyi */
        .wrapper.sidebar-collapsed .sidebar {
            transform: translateX(-260px);
        }
        .wrapper.sidebar-collapsed .main {
            margin-left: 0;
        }

        /* --- TOP BAR --- */
        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 36px;
        }

        .toggle-menu {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: white;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #64748b;
            font-size: 18px;
            user-select: none;
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .notif-btn {
            position: relative;
            background: none;
            border: none;
            cursor: pointer;
            color: #334155;
            display: flex;
            align-items: center;
        }

        .notif-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #e11d48;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: white;
            font-weight: bold;
            border: 2px solid #f8fafc;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            position: relative;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #00c4b4;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            font-weight: 600;
        }

        .user-info .name {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .user-info .role {
            font-size: 12px;
            color: #64748b;
        }

        /* --- HERO --- */
        .hero h1 {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
        }

        .hero p {
            margin-top: 6px;
            font-size: 15px;
            color: #64748b;
        }

        /* --- STATS CARD (3 Kolom Seimbang Sesuai Pilihan A) --- */
        .stats {
            margin-top: 32px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .stat-card h2 {
            font-size: 40px;
            font-weight: 700;
            color: #005953;
            margin-bottom: 8px;
        }

        .stat-card span {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        /* --- QUICK MENU --- */
        .quick-section {
            margin-top: 32px;
            background: white;
            padding: 28px;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
        }

        .quick-section h3 {
            font-size: 18px;
            color: #0f172a;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .quick-card {
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 240px;
        }

        .quick-card.green { background: #f0fdfa; }
        .quick-card.blue { background: #eff6ff; }
        .quick-card.orange { background: #fff7ed; }

        .icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .quick-card h4 {
            font-size: 16px;
            color: #0f172a;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .quick-card p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .quick-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 24px;
            background: white;
            border-radius: 8px;
            text-decoration: none;
            color: #008074;
            font-weight: 600;
            font-size: 14px;
            align-self: flex-start;
            margin-top: 20px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .quick-card.orange .quick-btn { color: #ea580c; }
        .quick-card.blue .quick-btn { color: #2563eb; }

        /* --- BOTTOM CONTAINER --- */
        .bottom-grid {
            margin-top: 32px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .panel-list {
            background: white;
            padding: 24px;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
        }

        .panel-list h3 {
            font-size: 16px;
            color: #0f172a;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .list-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .list-item:last-of-type {
            border-bottom: none;
        }

        .item-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .item-details h5 {
            font-size: 14px;
            color: #0f172a;
            font-weight: 600;
        }

        .item-details span {
            font-size: 12px;
            color: #94a3b8;
        }

        .view-all-btn {
            margin-top: 16px;
            text-decoration: none;
            color: #008074;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        /* --- FOOTER --- */
        .footer {
            margin-top: 48px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #94a3b8;
            text-align: left;
        }

        @media(max-width: 1200px) {
            .sidebar { display: none; }
            .main { margin-left: 0; }
            .stats { grid-template-columns: 1fr; }
            .quick-grid, .bottom-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <div class="logo">
            <div class="logo-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div>
                <h2>Sistem Kebencanaan</h2>
                <p>Admin Panel</p>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>
        <div class="nav">
            <a class="active" href="dashboard.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                Dashboard
            </a>
            <a href="bencana.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Kelola Bencana
            </a>
            <a href="laporan.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Verifikasi Laporan
            </a>
            <a href="mitigasi.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Mitigasi
            </a>
            <a class="logout" href="../../views/login.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar
            </a>
        </div>
    </div>

    <div class="main">
        <div class="top">
            <div class="toggle-menu" id="menuToggle">☰</div>
            <div class="user-actions">
                
                <div style="position: relative;">
                    <button class="notif-btn" id="notifToggle">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                        <span class="notif-badge"><?= $jumlahNotifikasi ?></span>
                    </button>

                    <div id="notifDropdown" style="display: none; position: absolute; top: 50px; right: 0; background: white; width: 300px; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); z-index: 1000; padding: 8px 0;">
                        <div style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9; font-weight: 700; font-size: 14px; color: #0f172a;">
                            Notifikasi Terbaru
                        </div>
                        <div style="max-height: 250px; overflow-y: auto;">
                            <?php if ($dataNotifDropdown && $dataNotifDropdown->num_rows > 0): ?>
                                <?php while($notif = $dataNotifDropdown->fetch_assoc()): ?>
                                    <a href="laporan.php" style="display: block; padding: 12px 16px; text-decoration: none; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">
                                        <p style="font-size: 13px; font-weight: 600; color: #0f172a; margin-bottom: 2px;">
                                            🚨 <?= htmlspecialchars($notif['jenis_bencana']) ?>
                                        </p>
                                        <span style="font-size: 11px; color: #94a3b8;">Lokasi: <?= htmlspecialchars($notif['lokasi']) ?></span>
                                    </a>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div style="padding: 16px; text-align: center; color: #64748b; font-size: 13px; font-style: italic;">
                                    Tidak ada notifikasi baru.
                                </div>
                            <?php endif; ?>
                        </div>
                        <a href="laporan.php" style="display: block; text-align: center; padding: 10px; font-size: 13px; color: #008074; font-weight: 600; text-decoration: none; background: #f8fafc; border-top: 1px solid #f1f5f9;">
                            Lihat Semua Laporan
                        </a>
                    </div>
                </div>

                <div class="user-profile" id="profileToggle">
                    <div class="avatar"><?= $inisial ?></div>
                    <div class="user-info">
                        <div class="name"><?= htmlspecialchars($nama) ?></div>
                        <div class="role">Super Admin <span style="font-size: 10px; margin-left: 2px;">▼</span></div>
                    </div>

                    <div id="profileDropdown" style="display: none; position: absolute; top: 55px; right: 0; background: white; width: 220px; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); z-index: 1000; padding: 6px 0;">
                        <div style="padding: 10px 16px; border-bottom: 1px solid #f1f5f9; font-size: 12px; color: #64748b; text-align: left;">
                            Masuk sebagai: <strong style="color: #0f172a; display: block; margin-top: 2px; font-size: 13px;"><?= htmlspecialchars($nama) ?></strong>
                        </div>
                        <a href="../login.php" style="display: flex; align-items: center; gap: 10px; padding: 10px 16px; text-decoration: none; color: #334155; font-size: 13px; font-weight: 500; transition: background 0.2s;">
                            ➕ Tambah Akun Baru
                        </a>
                        <a href="../login.php" style="display: flex; align-items: center; gap: 10px; padding: 10px 16px; text-decoration: none; color: #334155; font-size: 13px; font-weight: 500; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">
                            🔄 Pindah / Ganti Akun
                        </a>
                        <a href="../../views/login.php" style="display: flex; align-items: center; gap: 10px; padding: 10px 16px; text-decoration: none; color: #e11d48; font-size: 13px; font-weight: 600; background: #fff1f2; border-bottom-left-radius: 6px; border-bottom-right-radius: 6px; transition: background 0.2s;">
                            🚪 Keluar (Logout)
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="hero">
            <h1>Selamat datang, <?= htmlspecialchars($nama) ?></h1>
            <p>Pantau dan kelola seluruh sistem kebencanaan dengan cepat dan nyaman.</p>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h2><?= $totalBencana ?></h2>
                <span>Total Bencana</span>
            </div>
            <div class="stat-card">
                <h2><?= $laporanMasuk ?></h2>
                <span>Laporan Masuk</span>
            </div>
            <div class="stat-card">
                <h2><?= $laporanTerverifikasi ?></h2>
                <span>Laporan Terverifikasi</span>
            </div>
        </div>

        <div class="quick-section">
            <h3>Menu Cepat</h3>
            <div class="quick-grid">
                <div class="quick-card green">
                    <div>
                        <div class="icon-circle">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#008074" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                        </div>
                        <h4>Kelola Bencana</h4>
                        <p>Kelola data dan lokasi bencana.</p>
                    </div>
                    <a class="quick-btn" href="bencana.php">Buka →</a>
                </div>
                <div class="quick-card blue">
                    <div>
                        <div class="icon-circle">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
                        </div>
                        <h4>Verifikasi Laporan</h4>
                        <p>Kelola laporan dari masyarakat.</p>
                    </div>
                    <a class="quick-btn" href="laporan.php">Buka →</a>
                </div>
                <div class="quick-card orange">
                    <div>
                        <div class="icon-circle">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <h4>Mitigasi</h4>
                        <p>Kelola informasi mitigasi.</p>
                    </div>
                    <a class="quick-btn" href="mitigasi.php">Buka →</a>
                </div>
            </div>
        </div>

        <div class="bottom-grid">
            <div class="panel-list">
                <h3>Laporan Terbaru</h3>
                <div class="list-item">
                    <div class="item-icon" style="background: #e1f5fe;">🌧️</div>
                    <div class="item-details">
                        <h5>Banjir</h5>
                        <span>Baru saja</span>
                    </div>
                </div>
                <a href="laporan.php" class="view-all-btn">Lihat semua laporan →</a>
            </div>

            <div class="panel-list">
                <h3>Aktivitas Sistem</h3>
                <div class="list-item">
                    <div class="item-icon" style="background: #e0f2f1;">🗄️</div>
                    <div class="item-details">
                        <h5>Data diperbarui</h5>
                        <span>Otomatis</span>
                    </div>
                </div>
                <a href="bencana.php" class="view-all-btn">Lihat semua aktivitas →</a>
            </div>
        </div>

        <div class="footer">
            © 2026 Sistem Kebencanaan. All rights reserved.
        </div>
    </div>
</div>

<script>
    // FUNGSI TOGGLE SIDEBAR MENU
    document.getElementById('menuToggle').addEventListener('click', function() {
        document.querySelector('.wrapper').classList.toggle('sidebar-collapsed');
    });

    // FUNGSI TOGGLE DROPDOWN LONCENG NOTIFIKASI
    const notifToggle = document.getElementById('notifToggle');
    const notifDropdown = document.getElementById('notifDropdown');

    notifToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        profileDropdown.style.display = 'none'; // tutup profile jika sedang buka lonceng
        if (notifDropdown.style.display === 'none') {
            notifDropdown.style.display = 'block';
        } else {
            notifDropdown.style.display = 'none';
        }
    });

    // FUNGSI TOGGLE DROPDOWN USER PROFILE
    const profileToggle = document.getElementById('profileToggle');
    const profileDropdown = document.getElementById('profileDropdown');

    profileToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        notifDropdown.style.display = 'none'; // tutup lonceng jika sedang buka profile
        if (profileDropdown.style.display === 'none') {
            profileDropdown.style.display = 'block';
        } else {
            profileDropdown.style.display = 'none';
        }
    });

    // TUTUP DROPDOWN OTOMATIS JIKA MENGEKLIK DI LUAR ELEMEN
    document.addEventListener('click', function(e) {
        if (!notifToggle.contains(e.target) && !notifDropdown.contains(e.target)) {
            notifDropdown.style.display = 'none';
        }
        if (!profileToggle.contains(e.target)) {
            profileDropdown.style.display = 'none';
        }
    });
</script>

</body>
</html>