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
require_once "../../models/Bencana.php";

$db = new Database();
$conn = $db->connect();
$bencana = new Bencana($conn);
$data = $bencana->tampilSemua();

$nama = $_SESSION["nama"];
$inisial = strtoupper(substr($nama, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Bencana - Sistem Kebencanaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=400;500;600;700;800&display=swap" rel="stylesheet">
    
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

        /* --- SIDEBAR COPIED FROM LAPORAN.PHP --- */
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

        /* --- TOP BAR PERSIS SAMA --- */
        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 36px;
        }

        /* Style Tombol Hamburger Persis Laporan.php */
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
            cursor: pointer;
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

        /* Tombol Tambah Data Khusus Halaman Bencana */
        .btn-tambah {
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
        }
        .btn-tambah:hover {
            background: #005953;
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
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Badges */
        .badge-bahaya { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
        .badge-bahaya.aman { background: #e2e8f0; color: #475569; }
        .badge-bahaya.waspada { background: #fef9c3; color: #a16207; }
        .badge-bahaya.siaga { background: #fee2e2; color: #991b1b; }
        
        .badge-operasi { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 500; }
        .badge-operasi.proses { background: #fff7ed; color: #ea580c; }
        .badge-operasi.selesai { background: #f0fdf4; color: #16a34a; }

        .coordinate-text { font-family: monospace; color: #94a3b8; font-size: 12px; }
        
        /* Kolom Aksi */
        .actions-cell { display: flex; gap: 8px; }
        .btn-link { text-decoration: none; font-size: 13px; font-weight: 500; padding: 4px 8px; border-radius: 4px; transition: all 0.2s; }
        .btn-link.edit { color: #2563eb; background: #eff6ff; }
        .btn-link.edit:hover { background: #dbeafe; }
        .btn-link.hapus { color: #dc2626; background: #fef2f2; }
        .btn-link.hapus:hover { background: #fee2e2; }

        .footer { margin-top: 32px; font-size: 12px; color: #94a3b8; }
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
            <a href="dashboard.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                Dashboard
            </a>
            
            <a class="active" href="bencana.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Kelola Bencana
            </a>

            <a href="laporan.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Verifikasi Laporan
            </a>
            <a href="mitigasi.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Mitigasi
            </a>
            
            <a class="logout" href="../../views/login.php">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/></svg>
                Keluar
            </a>
        </div>
    </div>

    <div class="main">
        <div class="top">
            <div class="toggle-menu">☰</div>
            <div class="user-actions">
                <a href="tambah_bencana.php" class="btn-tambah">+ Tambah Data</a>
                <div class="user-profile">
                    <div class="avatar"><?= $inisial ?></div>
                    <div class="user-info">
                        <div class="name"><?= htmlspecialchars($nama) ?></div>
                        <div class="role">Admin ▼</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 12px;">
            <h1 style="font-size: 24px; font-weight: 700; color: #0f172a;">Kelola Data Bencana</h1>
            <p style="font-size: 14px; color: #64748b; margin-top: 4px;">Daftar riwayat dan koordinat bencana alam di lapangan.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Jenis Bencana</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Koordinat (Lat, Long)</th>
                        <th>Tingkat</th>
                        <th>Status Operasi</th>
                        <th style="width: 140px; text-align: center;">Aksi Operasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($row = $data->fetch_assoc()): 
                    ?>
                    <tr>
                        <td style="color: #64748b; font-weight: 600;">#<?= $no++; ?></td>
                        <td style="font-weight: 600; color: #0f172a;"><?= htmlspecialchars($row["jenis_bencana"]) ?></td>
                        <td><?= htmlspecialchars($row["lokasi"]) ?></td>
                        <td style="color: #475569;"><?= htmlspecialchars($row["tanggal"]) ?></td>
                        <td class="coordinate-text"><?= htmlspecialchars($row["latitude"] ?? '-') ?>, <?= htmlspecialchars($row["longitude"] ?? '-') ?></td>
                        
                        <td>
                            <?php 
                                $b_class = 'aman';
                                $status_text = strtolower($row["status"]);
                                if ($status_text == 'siaga') $b_class = 'siaga';
                                if ($status_text == 'waspada') $b_class = 'waspada';
                            ?>
                            <span class="badge-bahaya <?= $b_class ?>"><?= htmlspecialchars($row["status"]) ?></span>
                        </td>
                        
                        <td>
                            <?php 
                                $penanganan = $row["status_penanganan"] ?? 'Proses';
                                if (strtolower($penanganan) == 'selesai') {
                                    echo '<span class="badge-operasi selesai">✓ Selesai</span>';
                                } else {
                                    echo '<span class="badge-operasi proses">⏳ Proses</span>';
                                }
                            ?>
                        </td>

                        <td>
                            <div class="actions-cell" style="justify-content: center;">
                                <a class="btn-link edit" href="edit_bencana.php?id=<?= $row["id"] ?>">Edit</a>
                                <a class="btn-link hapus" onclick="return confirm('Yakin ingin hapus data?')" href="../../controllers/BencanaController.php?hapus=<?= $row["id"] ?>">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="footer">© 2026 Sistem Kebencanaan. All rights reserved.</div>
    </div>
</div>

</body>
</html>