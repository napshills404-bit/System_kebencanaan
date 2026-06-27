<?php
class Bencana {
    private $conn;
    private $table_name = "bencana";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Fungsi Tampil Semua Data
    public function tampilSemua() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        return $this->conn->query($query);
    }

    // FUNGSI TAMBAH DATA (Sudah diperbarui dengan kolom baru)
    public function tambah($jenis_bencana, $lokasi, $tanggal, $status, $status_penanganan, $latitude, $longitude, $deskripsi) {
        // Amankan input dari SQL Injection
        $jenis_bencana = $this->conn->real_escape_string($jenis_bencana);
        $lokasi = $this->conn->real_escape_string($lokasi);
        $tanggal = $this->conn->real_escape_string($tanggal);
        $status = $this->conn->real_escape_string($status);
        $status_penanganan = $this->conn->regular_escape_string($status_penanganan ?? 'Proses');
        $latitude = $this->conn->real_escape_string($latitude);
        $longitude = $this->conn->real_escape_string($longitude);
        $deskripsi = $this->conn->real_escape_string($deskripsi);

        $query = "INSERT INTO " . $this->table_name . " 
                  (jenis_bencana, lokasi, tanggal, status, status_penanganan, latitude, longitude, deskripsi) 
                  VALUES 
                  ('$jenis_bencana', '$lokasi', '$tanggal', '$status', '$status_penanganan', '$latitude', '$longitude', '$deskripsi')";
        
        return $this->conn->query($query);
    }

    // FUNGSI UBAH / UPDATE DATA (Sudah diperbarui dengan kolom baru)
    public function ubah($id, $jenis_bencana, $lokasi, $tanggal, $status, $status_penanganan, $latitude, $longitude, $deskripsi) {
        $id = $this->conn->real_escape_string($id);
        $jenis_bencana = $this->conn->real_escape_string($jenis_bencana);
        $lokasi = $this->conn->real_escape_string($lokasi);
        $tanggal = $this->conn->real_escape_string($tanggal);
        $status = $this->conn->real_escape_string($status);
        $status_penanganan = $this->conn->real_escape_string($status_penanganan);
        $latitude = $this->conn->real_escape_string($latitude);
        $longitude = $this->conn->real_escape_string($longitude);
        $deskripsi = $this->conn->real_escape_string($deskripsi);

        $query = "UPDATE " . $this->table_name . " SET 
                  jenis_bencana = '$jenis_bencana', 
                  lokasi = '$lokasi', 
                  tanggal = '$tanggal', 
                  status = '$status', 
                  status_penanganan = '$status_penanganan', 
                  latitude = '$latitude', 
                  longitude = '$longitude', 
                  deskripsi = '$deskripsi' 
                  WHERE id = '$id'";
        
        return $this->conn->query($query);
    }

    // Fungsi Hapus Data
    public function hapus($id) {
        $id = $this->conn->real_escape_string($id);
        $query = "DELETE FROM " . $this->table_name . " WHERE id = '$id'";
        return $this->conn->query($query);
    }
}