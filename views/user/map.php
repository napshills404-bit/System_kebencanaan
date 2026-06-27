<?php
require_once "../../config/Database.php";

$db = new Database();
$conn = $db->connect();

// Ambil data bencana untuk dipetakan
$data = $conn->query("SELECT * FROM bencana");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Pemantauan Kebencanaan - Sistem Kebencanaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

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
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* --- NAVBAR --- */
        nav {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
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

        /* --- UTILITY & SEARCH PANEL --- */
        .map-container {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .search-panel {
            position: absolute;
            top: 20px;
            left: 20px;
            background: white;
            padding: 16px;
            border-radius: 14px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 999;
            display: flex;
            gap: 10px;
            border: 1px solid #e2e8f0;
            width: calc(100% - 40px);
            max-width: 540px;
        }

        .search-panel input {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
        }

        .search-panel input:focus {
            border-color: #008074;
            background: white;
        }

        .search-panel button {
            background: #008074;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .search-panel button:hover {
            background: #044e47;
        }

        /* --- MAP FRAME --- */
        #map {
            width: 100%;
            height: 100%;
        }

        /* Custom Popup Leaflet styling */
        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            padding: 6px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .popup-title {
            font-weight: 700;
            font-size: 15px;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .popup-info {
            font-size: 13px;
            color: #475569;
            margin-bottom: 6px;
        }

        .popup-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-darurat { background: #ffe4e6; color: #e11d48; }
        .badge-siaga { background: #fff7ed; color: #ea580c; }
        .badge-selesai { background: #f0fdf4; color: #16a34a; }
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
            <a class="active" href="map.php">Peta Bencana</a>
            <a href="mitigasi.php">Edukasi Mitigasi</a>
            <a class="btn-lapor" href="lapor.php">🚨 Laporkan Kejadian</a>
        </div>
    </nav>

    <div class="map-container">
        
        <div class="search-panel">
            <input id="lat" type="text" placeholder="Masukkan Latitude (cth: -7.795)">
            <input id="lng" type="text" placeholder="Masukkan Longitude (cth: 110.369)">
            <button onclick="cariLokasi()">Cari Lokasi</button>
        </div>

        <div id="map"></div>

    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        // Inisialisasi peta ke koordinat pusat Jawa/Yogyakarta secara default
        var map = L.map("map").setView([-7.79558, 110.36949], 8);

        // Memuat Layer Peta Terbuka dari OpenStreetMap
        L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        var pencarianMarker;

        // Fungsi Cari Lokasi Kustom Berdasarkan Input Koordinat
        function cariLokasi(){
            var lat = parseFloat(document.getElementById("lat").value);
            var lng = parseFloat(document.getElementById("lng").value);

            if(isNaN(lat) || isNaN(lng)) {
                alert("Harap masukkan koordinat angka Latitude dan Longitude dengan benar.");
                return;
            }

            map.setView([lat, lng], 14);

            if(pencarianMarker){
                map.removeLayer(pencarianMarker);
            }

            pencarianMarker = L.marker([lat, lng])
                .addTo(map)
                .bindPopup("<div class='popup-title'>📍 Titik Pencarian Anda</div>")
                .openPopup();
        }

        // Loop PHP untuk memetakan database koordinat kebencanaan
        <?php while($row = $data->fetch_assoc()): ?>
            // Logika sederhana penentuan warna marker bawaan leaflet melalui filter hue jika diperlukan,
            // atau memisahkan pengemasan popup dinamis.
            var statusStyle = "<?= strtolower($row['status']) ?>";
            var badgeClass = "popup-badge badge-" + statusStyle;

            var popupContent = `
                <div class="popup-title">🌋 <?= htmlspecialchars($row["jenis_bencana"]) ?></div>
                <div class="popup-info">📍 <?= htmlspecialchars($row["lokasi"]) ?></div>
                <span class="${badgeClass}"><?= htmlspecialchars($row["status"]) ?></span>
            `;

            L.marker([<?= $row["latitude"] ?>, <?= $row["longitude"] ?>])
                .addTo(map)
                .bindPopup(popupContent);
        <?php endwhile; ?>
    </script>

</body>
</html>