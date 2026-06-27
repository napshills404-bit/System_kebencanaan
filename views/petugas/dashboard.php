<?php
session_start();

// Proteksi Session: Pastikan hanya User dengan role 'petugas' yang bisa masuk
if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] != "petugas"
) {
    header("Location: ../login.php");
    exit;
}

$nama = $_SESSION["nama"];
$inisial = strtoupper(substr($nama, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Sistem Kebencanaan</title>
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
            width: 100%;
        }

        /* --- SIDEBAR PETUGAS --- */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            padding: 24px 16px;
            border-right: 1px solid #f1f5f9;
            display: flex;
            flex-direction: column;
            z-index: 100;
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
            margin-top: 24px;
            background: #fff1f2;
            color: #e11d48;
        }

        /* --- MAIN AREA --- */
        .main {
            margin-left: 260px;
            padding: 32px 40px;
            flex: 1;
            width: calc(100% - 260px);
            display: flex;
            flex-direction: column;
            background: #f8fafc;
            min-width: 0;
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
            color: #64748b;
            font-size: 18px;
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
            color: #334155;
            display: flex;
            align-items: center;
        }

        .notif-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #008074;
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
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #0ea5e9; /* Pembeda visual: Petugas menggunakan warna biru cerah */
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
        .hero {
            margin-bottom: 32px;
        }

        .hero h1 {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        .hero p {
            font-size: 15px;
            color: #64748b;
            margin-top: 6px;
        }

        /* --- CARDS MENU CEPAT --- */
        .quick-section {
            margin-bottom: 32px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 180px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.01);
        }

        .card-body h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .card-body p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
        }

        .btn-card {
            align-self: flex-start;
            margin-top: 16px;
            text-decoration: none;
            background: #f1f5f9;
            color: #334155;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .card.blue-theme { border-top: 4px solid #3b82f6; }
        .card.orange-theme { border-top: 4px solid #f97316; }

        .card.blue-theme .btn-card:hover { background: #3b82f6; color: white; }
        .card.orange-theme .btn-card:hover { background: #f97316; color: white; }

        /* --- AKTIVITAS TERBARU --- */
        .activity-panel {
            background: white;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            padding: 24px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-info {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #334155;
        }

        .activity-dot {
            width: 8px;
            height: 8px;
            background: #0ea5e9;
            border-radius: 50%;
        }

        .activity-time {
            color: #94a3b8;
            font-size: 13px;
        }

        /* --- FOOTER --- */
        .footer {
            margin-top: auto;
            padding-top: 48px;
            font-size: 12px;
            color: #94a3b8;
        }

        @media(max-width: 1024px) {
            .sidebar { display: none; }
            .main { margin-left: 0; width: 100%; }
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
                <p>Petugas Lapangan</p>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>
        <div class="nav">
            <a class="active" href="#">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                Dashboard
            </a>
            <a href="../admin/laporan.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Verifikasi Laporan
            </a>
            <a href="../admin/mitigasi.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Mitigasi
            </a>
            <a class="logout" href="../login.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/></svg>
                Keluar
            </a>
        </div>
    </div>

    <div class="main">
        <div class="top">
            <div class="toggle-menu">☰</div>
            <div class="user-actions">
                <button class="notif-btn">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span class="notif-badge">2</span>
                </button>
                <div class="user-profile">
                    <div class="avatar"><?= $inisial ?></div>
                    <div class="user-info">
                        <div class="name"><?= htmlspecialchars($nama) ?></div>
                        <div class="role">Petugas Teknis ▼</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero">
            <h1>Selamat datang, <?= htmlspecialchars($nama) ?> 👋</h1>
            <p>Halaman kontrol operasi lapangan. Selesaikan verifikasi laporan darurat warga dan publikasikan mitigasi secepatnya.</p>
        </div>

        <div class="quick-section">
            <div class="section-title">Aksi Operasional Cepat</div>
            <div class="cards-grid">
                <div class="card blue-theme">
                    <div class="card-body">
                        <h3>Verifikasi Laporan</h3>
                        <p>Validasi laporan masuk dari masyarakat terkait kebencanaan agar dapat segera ditindaklanjuti.</p>
                    </div>
                    <a href="../admin/laporan.php" class="btn-card">Buka Fitur →</a>
                </div>

                <div class="card orange-theme">
                    <div class="card-body">
                        <h3>Edukasi Mitigasi</h3>
                        <p>Tulis panduan atau instruksi keselamatan taktis penanganan bencana bagi wilayah terdampak.</p>
                    </div>
                    <a href="../admin/mitigasi.php" class="btn-card">Buka Fitur →</a>
                </div>
            </div>
        </div>

        <div class="section-title">Riwayat Tugas Terkini</div>
        <div class="activity-panel">
            <div class="activity-item">
                <div class="activity-info">
                    <div class="activity-dot"></div>
                    <span>Memvalidasi Laporan Banjir Rob</span>
                </div>
                <div class="activity-time">10 Menit yang lalu</div>
            </div>
            <div class="activity-item">
                <div class="activity-info">
                    <div class="activity-dot"></div>
                    <span>Mengunggah Panduan Mitigasi Gempa</span>
                </div>
                <div class="activity-time">1 Jam yang lalu</div>
            </div>
            <div class="activity-item">
                <div class="activity-info">
                    <div class="activity-dot"></div>
                    <span>Sistem Otentikasi Berhasil Masuk</span>
                </div>
                <div class="activity-time">Baru Saja</div>
            </div>
        </div>

        <div class="footer">
            © 2025 Sistem Kebencanaan. All rights reserved.
        </div>
    </div>
</div>

</body>
</html>