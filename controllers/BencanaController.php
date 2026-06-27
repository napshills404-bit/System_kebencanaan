<?php
session_start();

// Pastikan hanya admin yang bisa mengakses controller operasi ini
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../views/login.php");
    exit;
}

require_once "../config/Database.php";
require_once "../models/Bencana.php";

$db = new Database();
$conn = $db->connect();
$bencanaObj = new Bencana($conn);

// 1. PROSES TAMBAH DATA BENCANA
if (isset($_GET['aksi']) && $_GET['aksi'] == 'tambah') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jenis_bencana     = $_POST['jenis_bencana'];
        $lokasi            = $_POST['lokasi'];
        $tanggal           = $_POST['tanggal'];
        $status            = $_POST['status'];
        $status_penanganan = $_POST['status_penanganan']; // Menangkap status baru
        $latitude          = $_POST['latitude'];          // Menangkap latitude baru
        $longitude         = $_POST['longitude'];         // Menangkap longitude baru
        $deskripsi         = $_POST['deskripsi'];

        $simpan = $bencanaObj->tambah($jenis_bencana, $lokasi, $tanggal, $status, $status_penanganan, $latitude, $longitude, $deskripsi);

        if ($simpan) {
            echo "<script>alert('Data bencana berhasil ditambahkan!'); window.location='../views/admin/bencana.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan data!'); window.history.back();</script>";
        }
    }
}

// 2. PROSES UBAH / EDIT DATA BENCANA
if (isset($_GET['aksi']) && $_GET['aksi'] == 'ubah') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id                = $_POST['id'];
        $jenis_bencana     = $_POST['jenis_bencana'];
        $lokasi            = $_POST['lokasi'];
        $tanggal           = $_POST['tanggal'];
        $status            = $_POST['status'];
        $status_penanganan = $_POST['status_penanganan']; // Menangkap status penanganan update
        $latitude          = $_POST['latitude'];          // Menangkap latitude update
        $longitude         = $_POST['longitude'];         // Menangkap longitude update
        $deskripsi         = $_POST['deskripsi'];

        $update = $bencanaObj->ubah($id, $jenis_bencana, $lokasi, $tanggal, $status, $status_penanganan, $latitude, $longitude, $deskripsi);

        if ($update) {
            echo "<script>alert('Data bencana berhasil diperbarui!'); window.location='../views/admin/bencana.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data!'); window.history.back();</script>";
        }
    }
}

// 3. PROSES HAPUS DATA BENCANA
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $hapus = $bencanaObj->hapus($id);

    if ($hapus) {
        echo "<script>alert('Data bencana berhasil dihapus!'); window.location='../views/admin/bencana.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='../views/admin/bencana.php';</script>";
    }
}