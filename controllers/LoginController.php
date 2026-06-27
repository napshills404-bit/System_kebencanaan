<?php

session_start();

require_once "../config/Database.php";
require_once "../models/User.php";

$db = new Database();
$conn = $db->connect();
$user = new User($conn);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    $result = $user->login($username, $password);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();

        /* Cek apakah role yang dipilih sesuai dengan role di database */
        if ($data["role"] != $role) {
            header("Location: ../views/login.php?error=1");
            exit;
        }

        $_SESSION["id"] = $data["id"];
        $_SESSION["nama"] = $data["nama"];
        $_SESSION["role"] = $data["role"];

        /* Alur Pengalihan (Redirect) berdasarkan Role */
        if ($role == "admin") {
            header("Location: ../views/admin/dashboard.php");
            exit;
        }

        if ($role == "petugas") {
            header("Location: ../views/petugas/dashboard.php");
            exit;
        }

        if ($role == "masyarakat") {
            // PERBAIKAN: Diarahkan ke home.php sesuai file asli di folder Anda
            header("Location: ../views/user/home.php");
            exit;
        }

    } else {
        /* Gagal Login */
        header("Location: ../views/login.php?error=1");
        exit;
    }
}
?>