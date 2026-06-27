<?php
require_once "../../config/Database.php";
require_once "../../models/Mitigasi.php";

$db = new Database();
$conn = $db->connect();

// Ambil semua data panduan mitigasi dari database
$mitigasi = new Mitigasi($conn);
$dataMitigasi = $mitigasi->tampilSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edukasi Mitigasi Bencana - Sistem Kebencanaan</title>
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
        }

        /* --- HEADER SEKSI --- */
        .header-section {
            background: linear-gradient(135deg, #f8fafc, #edf2f7);
            padding: 50px 8% 40px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-title h1 {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        .header-title p {
            font-size: 14px;
            color: #64748b;
            margin-top: 6px;
            max-width: 500px;
        }

        /* --- SEARCH BOX --- */
        .search-container {
            position: relative;
            width: 100%;
            max-width: 360px;
        }

        .search-container input {
            width: 100%;
            padding: 12px 16px 12px 42px;
            background: white;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
        }

        .search-container input:focus {
            border-color: #008074;
            box-shadow: 0 0 0 3px rgba(0, 128, 116, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 16px;
            pointer-events: none;
        }

        /* --- LAYOUT GRID --- */
        .container {
            padding: 40px 8%;
        }

        .mitigasi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 28px;
        }

        .mitigasi-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01);
            display: flex;
            flex-direction: column;
            gap: 14px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .mitigasi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
        }

        .card-icon {
            width: 44px;
            height: 44px;
            background: #e6f2f1;
            color: #008074;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        .mitigasi-card h2 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.4;
        }

        .mitigasi-card p {
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
            white-space: pre-line;
            flex: 1;
        }

        .card-footer {
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #94a3b8;
        }

        /* --- EMPTY STATE --- */
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
            font-style: italic;
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-logo">
            <div class="nav-logo-icon">🛡</div>
            Sistem Kebencanaan
        </div>
        <div class="nav-links">
            <a href="home.php">Beranda</a>
            <a href="map.php">Peta Bencana</a>
            <a class="active" href="mitigasi.php">Edukasi Mitigasi</a>
            <a class="btn-lapor" href="lapor.php">🚨 Laporkan Kejadian</a>
        </div>
    </nav>

    <div class="header-section">
        <div class="header-title">
            <h1>Panduan Edukasi Mitigasi</h1>
            <p>Pahami langkah penyelematan diri sebelum, saat terjadi, dan sesudah bencana alam melanda wilayah Anda.</p>
        </div>
        
        <div class="search-container">
            <span class="search-icon">🔍</span>
            <input type="text" id="keyword" onkeyup="cariPanduan()" placeholder="Cari panduan (cth: Gempa)...">
        </div>
    </div>

    <div class="container">
        <div class="mitigasi-grid" id="daftarMitigasi">
            <?php if($dataMitigasi->num_rows > 0): ?>
                <?php while($row = $dataMitigasi->fetch_assoc()): ?>
                <div class="mitigasi-card">
                    <div class="card-icon">📖</div>
                    <h2><?= htmlspecialchars($row['judul']) ?></h2>
                    <p><?= htmlspecialchars($row['isi']) ?></p>
                    <div class="card-footer">
                        <span>Resmi dari Pemerintah</span>
                        <span>🛡️ Terverifikasi</span>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-results">Belum ada panduan edukasi mitigasi yang diterbitkan oleh petugas.</div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function cariPanduan() {
            var input = document.getElementById("keyword");
            var filter = input.value.toLowerCase();
            var grid = document.getElementById("daftarMitigasi");
            var cards = grid.getElementsByClassName("mitigasi-card");
            var found = false;

            for (var i = 0; i < cards.length; i++) {
                var title = cards[i].getElementsByTagName("h2")[0];
                var body = cards[i].getElementsByTagName("p")[0];
                
                if (title || body) {
                    var txtTitle = title.textContent || title.innerText;
                    var txtBody = body.textContent || body.innerText;
                    
                    if (txtTitle.toLowerCase().indexOf(filter) > -1 || txtBody.toLowerCase().indexOf(filter) > -1) {
                        cards[i].style.display = "";
                        found = true;
                    } else {
                        cards[i].style.display = "none";
                    }
                }
            }
        }
    </script>

</body>
</html>