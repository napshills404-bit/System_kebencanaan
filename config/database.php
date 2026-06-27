<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "db_kebencanaan";

    public $conn;

    public function connect()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->database
        );

        if ($this->conn->connect_error) {
            die(
                "Koneksi gagal: " .
                $this->conn->connect_error
            );
        }

        return $this->conn;
    }
}

?>