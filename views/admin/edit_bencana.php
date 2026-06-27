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
$bencanaObj = new Bencana($conn);

if (!isset($_GET['id'])) {
    header("Location: bencana.php");
    exit;
}

$id = $_GET['id'];
$query = $conn->query("SELECT * FROM bencana WHERE id = '$id'");
$data = $query->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='bencana.php';</script>";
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
    <title>Edit Data Bencana - Sistem Kebencanaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; color: #1e293b; overflow-x: hidden; }
        .wrapper { display: flex; min-height: 100vh; }
        
        /* --- SIDEBAR STYLE --- */
        .sidebar { width: 260px; height: 100vh; position: fixed; background: white; padding: 24px 16px; border-right: 1px solid #f1f5f9; display: flex; flex-direction: column; z-index: 999; }
        .logo { display: flex; gap: 12px; align-items: center; padding-bottom: 24px; padding-left: 8px; }
        .logo-icon { width: 42px; height: 42px; border-radius: 10px; background: #005953; display: flex; align-items: center; justify-content: center; }
        .logo h2 { font-size: 14px; font-weight: 700; color: #0f172a; }
        .logo p { color: #64748b; font-size: 12px; }
        .menu-title { margin: 24px 0 12px 12px; font-size: 11px; color: #64748b; font-weight: 600; letter-spacing: 0.05em; }
        .nav { display: flex; flex-direction: column; gap: 4px; }
        .nav a { text-decoration: none; color: #334155; padding: 12px 14px; border-radius: 10px; display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 500; transition: all 0.2s; }
        .nav a:hover { background: #f1f5f9; }
        .nav a.active { background: #008074; color: white; }
        .nav a.logout { margin-top: 12px; background: #fff1f2; color: #e11d48; }

        /* --- MAIN CONTENT STYLE --- */
        .main { margin-left: 260px; padding: 32px 40px; flex: 1; background: #f8fafc; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 36px; }
        .page-title h1 { font-size: 24px; font-weight: 700; color: #0f172a; }
        .page-title p { font-size: 14px; color: #64748b; margin-top: 4px; }
        .avatar { width: 44px; height: 44px; border-radius: 50%; background: #00c4b4; color: white; display: flex; justify-content: center; align-items: center; font-size: 16px; font-weight: 600; }

        /* --- CONTAINER FORM MODERN --- */
        .form-container { background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 32px; max-width: 800px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full-width { grid-column: span 2; }
        label { font-size: 14px; font-weight: 600; color: #334155; }
        input[type="text"], select, textarea { width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; color: #0f172a; background-color: #ffffff; transition: all 0.2s ease; outline: none; }
        input:focus, select:focus, textarea:focus { border-color: #008074; box-shadow: 0 0 0 4px rgba(0, 128, 116, 0.1); }
        textarea { resize: vertical; min-height: 120px; }

        /* --- ACTION BUTTONS --- */
        .btn-group { display: flex; justify-content: flex-end; gap: 12px; margin-top: 8px; border-top: 1px solid #f1f5f9; padding-top: 24px; }
        .btn { padding: 12px 24px; font-size: 14px; font-weight: 600; border-radius: 10px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s ease; }
        .btn-secondary { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .btn-secondary:hover { background: #e2e8f0; color: #1e293b; }
        .btn-primary { background: #008074; color: white; border: none; box-shadow: 0 2px 4px rgba(0, 128, 116, 0.15); }
        .btn-primary:hover { background: #005953; }
        .footer { margin-top: 48px; padding-top: 24px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8; }

        @media(max-width: 768px) {
            .sidebar { display: none; }
            .main { margin-left: 0; padding: 20px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <div class="logo">
            <div class="logo-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
            <div><h2>Sistem Kebencanaan</h2><p>Admin Panel</p></div>
        </div>
        <div class="menu-title">MENU UTAMA</div>
        <div class="nav">
            <a href="dashboard.php"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg> Dashboard</a>
            <a class="active" href="bencana.php"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg> Kelola Bencana</a>
            <a href="laporan.php"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg> Verifikasi Laporan</a>
            <a href="mitigasi.php"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg> Mitigasi</a>
            <a class="logout" href="../../views/login.php"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/></svg> Keluar</a>
        </div>
    </div>

    <div class="main">
        <div class="top">
            <div class="page-title">
                <h1>Edit Data Bencana</h1>
                <p>Ubah informasi detail serta status penanganan kejadian bencana.</p>
            </div>
            <div class="user-profile">
                <div class="avatar"><?= $inisial ?></div>
                <div class="user-info" style="margin-left: 12px;"><div class="name"><?= htmlspecialchars($nama) ?></div></div>
            </div>
        </div>

        <div class="form-container">
            <form action="../../controllers/BencanaController.php?aksi=ubah" method="POST">
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="jenis_bencana">Jenis Bencana</label>
                        <input type="text" id="jenis_bencana" name="jenis_bencana" value="<?= htmlspecialchars($data['jenis_bencana']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi Kejadian</label>
                        <input type="text" id="lokasi" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal Kejadian</label>
                        <input type="text" id="tanggal" name="tanggal" value="<?= htmlspecialchars($data['tanggal']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="status">Tingkat Bahaya</label>
                        <select id="status" name="status" required>
                            <option value="Aman" <?= strtolower($data['status']) == 'aman' ? 'selected' : '' ?>>🟢 Aman</option>
                            <option value="Waspada" <?= strtolower($data['status']) == 'waspada' ? 'selected' : '' ?>>🟡 Waspada</option>
                            <option value="Siaga" <?= strtolower($data['status']) == 'siaga' ? 'selected' : '' ?>>🟠 Siaga</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status_penanganan">Status Kondisi / Penanganan</label>
                        <select id="status_penanganan" name="status_penanganan" required>
                            <option value="Proses" <?= (isset($data['status_penanganan']) && strtolower($data['status_penanganan']) == 'proses') ? 'selected' : '' ?>>⏳ Masih Berlangsung (Proses)</option>
                            <option value="Selesai" <?= (isset($data['status_penanganan']) && strtolower($data['status_penanganan']) == 'selesai') ? 'selected' : '' ?>>✅ Selesai Ditangani</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="latitude">Latitude</label>
                        <input type="text" id="latitude" name="latitude" value="<?= htmlspecialchars($data['latitude'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="longitude">Longitude</label>
                        <input type="text" id="longitude" name="longitude" value="<?= htmlspecialchars($data['longitude'] ?? '') ?>">
                    </div>

                    <div class="form-group full-width">
                        <label for="deskripsi">Deskripsi Dampak / Kronologi</label>
                        <textarea id="deskripsi" name="deskripsi" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="bencana.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <div class="footer">© 2026 Sistem Kebencanaan. All rights reserved.</div>
    </div>
</div>

</body>
</html>