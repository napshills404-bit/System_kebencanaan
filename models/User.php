<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function login($username, $password)
    {
        // PERBAIKAN: Mengembalikan nama tabel ke 'users' sesuai database Anda
        $sql = "SELECT * FROM users WHERE username='$username' AND password='$password' LIMIT 1";
        
        $result = $this->conn->query($sql);
        return $result;
    }
}
?>