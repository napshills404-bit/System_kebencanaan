<?php

require_once "../config/Database.php";
require_once "../models/Mitigasi.php";

$db = new Database();

$conn = $db->connect();

$mitigasi = new Mitigasi($conn);

if(isset($_POST["simpan"])){

$result = $mitigasi->tambah(

$_POST["judul"],

$_POST["isi"]

);

if($result){

header(
"Location: ../views/admin/mitigasi.php"
);

exit;

}

die(
"Gagal menyimpan mitigasi"
);

}

echo "Controller aktif";

?>