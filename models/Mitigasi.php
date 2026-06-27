<?php

class Mitigasi
{

private $conn;

public function __construct($db)
{
$this->conn=$db;
}

public function tampilSemua()
{

return $this->conn->query(

"SELECT *
FROM mitigasi
ORDER BY id DESC"

);

}

public function tambah(
$judul,
$isi
){

return $this->conn->query(

"INSERT INTO mitigasi(

judul,
isi

)

VALUES(

'$judul',

'$isi'

)"

);

}

}

?>