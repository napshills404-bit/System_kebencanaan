<?php
session_start();

// Proteksi Session: Izinkan Admin ATAU Petugas untuk mengakses halaman ini
if (!isset($_SESSION["role"]) || ($_SESSION["role"] != "admin" && $_SESSION["role"] != "petugas")) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/Database.php";
require_once "../../models/Laporan.php";

$db = new Database();
$conn = $db->connect();

$laporan = new Laporan($conn);
$data = $laporan->tampilSemua();

$nama = $_SESSION["nama"];
$role_User = $_SESSION["role"];
$inisial = strtoupper(substr($nama, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan - Sistem Kebencanaan</title>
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

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR DILINDUNGI --- */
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
            margin-top: 12px;
            background: #fff1f2;
            color: #e11d48;
        }

        /* --- MAIN AREA --- */
        .main {
            margin-left: 260px;
            padding: 32px 40px;
            flex: 1;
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

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: <?= $role_User == 'admin' ? '#00c4b4' : '#0ea5e9' ?>;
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
            text-transform: capitalize;
        }

        /* --- TABLE CARD CONTAINER --- */
        .table-container {
            background: white;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            overflow: hidden;
            width: 100%;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #475569;
            padding: 16px 24px;
            font-size: 13px;
            font-weight: 700;
            border-bottom: 1px solid #f1f5f9;
        }

        td {
            padding: 18px 24px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* --- BADGE STATUS --- */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge.pending { background: #fff7ed; color: #ea580c; }
        .badge.verified { background: #f0fdf4; color: #16a34a; }

        /* --- BUTTONS --- */
        .btn-verif {
            text-decoration: none;
            background: #008074;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-verif:hover {
            background: #005953;
        }

        .text-muted {
            color: #94a3b8;
            font-style: italic;
            font-size: 13px;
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
                <p><?= $role_User == 'admin' ? 'Admin Panel' : 'Petugas Lapangan' ?></p>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>
        <div class="nav">
            <a href="<?= $role_User == 'admin' ? 'dashboard.php' : '../petugas/dashboard.php' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                Dashboard
            </a>
            
            <?php if ($role_User == 'admin'): ?>
            <a href="bencana.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Kelola Bencana
            </a>
            <?php endif; ?>

            <a class="active" href="#">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Verifikasi Laporan
            </a>
            <a href="mitigasi.php">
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
                <div class="user-profile">
                    <div class="avatar"><?= $inisial ?></div>
                    <div class="user-info">
                        <div class="name"><?= htmlspecialchars($nama) ?></div>
                        <div class="role"><?= htmlspecialchars($role_User) ?> ▼</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 12px;">
            <h1 style="font-size: 24px; font-weight: 700; color: #0f172a;">Validasi Masukan Laporan Warga</h1>
            <p style="font-size: 14px; color: #64748b; margin-top: 4px;">Gunakan hak akses peninjauan Anda untuk memverifikasi laporan kejadian bencana di lapangan.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NAMA PELAPOR</th>
                        <th>JENIS BENCANA</th>
                        <th>LOKASI KEJADIAN</th>
                        <th>STATUS VALIDASI</th>
                        <th style="text-align: center;">AKSI OPERASI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $data->fetch_assoc()): ?>
                    <tr>
                        <td><strong>#<?= $row["id"] ?></strong></td>
                        <td><?= htmlspecialchars($row["nama_pelapor"]) ?></td>
                        <td><?= htmlspecialchars($row["jenis_bencana"]) ?></td>
                        <td><?= htmlspecialchars($row["lokasi"]) ?></td>
                        <td>
                            <?php if ($row["status"] == "Diverifikasi" || $row["status"] == "Selesai"): ?>
                                <span class="badge verified">✓ Diverifikasi</span>
                            <?php else: ?>
                                <span class="badge pending">● Menunggu</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center;">
                            <?php if($row["status"] != "Diverifikasi" && $row["status"] != "Selesai"): ?>
                                <a class="btn-verif" href="../../controllers/LaporanController.php?verifikasi=<?= $row["id"] ?>">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                    Setujui Valid
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Sudah Diproses</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>