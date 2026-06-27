<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporkan Kejadian Bencana - Sistem Kebencanaan</title>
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

        .nav-links a:hover {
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

        /* --- CONTAINER FORM --- */
        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        h1 {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .sub-title {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .form-row-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            background: white;
            border-color: #008074;
            box-shadow: 0 0 0 3px rgba(0, 128, 116, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        button {
            width: 100%;
            background: #e11d48;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(225, 29, 72, 0.2);
            transition: background 0.2s;
            margin-top: 10px;
        }

        button:hover {
            background: #be123c;
        }

        /* --- NOTIFIKASI SUKSES --- */
        .success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #16a34a;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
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
            <a href="mitigasi.php">Edukasi Mitigasi</a>
            <a class="btn-lapor" href="lapor.php">🚨 Laporkan Kejadian</a>
        </div>
    </nav>

    <div class="container">
        <div class="box">
            <h1>Laporkan Kejadian Bencana</h1>
            <p class="sub-title">Bantu petugas mendeteksi bencana lebih cepat. Isi formulir di bawah ini dengan data yang valid.</p>

            <?php if(isset($_GET["sukses"])): ?>
            <div class="success">
                <span>✅</span> Laporan darurat Anda berhasil dikirim dan akan segera diperiksa oleh petugas.
            </div>
            <?php endif; ?>

            <form method="POST" action="../../controllers/LaporanController.php">
                <div class="form-group">
                    <label for="nama">Nama Pelapor</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis Bencana</label>
                    <select id="jenis" name="jenis" required>
                        <option value="" disabled selected>-- Pilih Jenis Bencana --</option>
                        <option>Erupsi</option>
                        <option>Banjir</option>
                        <option>Tanah Longsor</option>
                        <option>Gempa Bumi</option>
                        <option>Angin Puting Beliung</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi/Alamat Kejadian</label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Jl. Malioboro No. 12, Yogyakarta" required>
                </div>

                <div class="form-row-grid">
                    <div class="form-group">
                        <label for="latitude">Latitude</label>
                        <input type="text" id="latitude" name="latitude" placeholder="-7.7970" required>
                    </div>
                    <div class="form-group">
                        <label for="longitude">Longitude</label>
                        <input type="text" id="longitude" name="longitude" placeholder="110.3705" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi & Kondisi Terkini</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Ceritakan detail kronologi singkat atau bantuan darurat yang sangat dibutuhkan saat ini..."></textarea>
                </div>

                <button type="submit" name="lapor">
                    🚀 Kirim Laporan Darurat
                </button>
            </form>
        </div>
    </div>

</body>
</html>