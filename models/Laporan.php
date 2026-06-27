<?php

class Laporan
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
FROM laporan_bencana
ORDER BY id DESC"

);

}

public function simpan(
$nama,
$jenis,
$lokasi,
$latitude,
$longitude,
$deskripsi,
$tanggal
){

return $this->conn->query(

"INSERT INTO laporan_bencana(

nama_pelapor,
jenis_bencana,
lokasi,
latitude,
longitude,
deskripsi,
tanggal_lapor

)

VALUES(

'$nama',

'$jenis',

'$lokasi',

'$latitude',

'$longitude',

'$deskripsi',

'$tanggal'

)"

);

}

public function verifikasi($id)
{

$data=

$this->conn->query(

"SELECT *
FROM laporan_bencana
WHERE id=$id"

);

$row=
$data->fetch_assoc();

$this->conn->query(

"INSERT INTO bencana(

jenis_bencana,
lokasi,
latitude,
longitude,
tanggal,
status,
deskripsi

)

VALUES(

'{$row["jenis_bencana"]}',

'{$row["lokasi"]}',

'{$row["latitude"]}',

'{$row["longitude"]}',

CURDATE(),

'Siaga',

'{$row["deskripsi"]}'

)"

);

return $this->conn->query(

"UPDATE laporan_bencana

SET status='Diverifikasi'

WHERE id=$id"

);

}

}

?>