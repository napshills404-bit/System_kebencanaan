<?php

error_reporting(E_ALL);

ini_set("display_errors",1);

require_once "../config/Database.php";
require_once "../models/Laporan.php";

$db =
new Database();

$conn =
$db->connect();

$laporan =
new Laporan($conn);

if(
isset($_POST["lapor"])
){

$result=

$laporan->simpan(

$_POST["nama"],
$_POST["jenis"],
$_POST["lokasi"],
$_POST["latitude"],
$_POST["longitude"],
$_POST["deskripsi"],
date("Y-m-d")

);

if($result){

header(
"Location: ../views/user/lapor.php?sukses=1"
);

exit;

}

die(
"Gagal simpan laporan"
);

}

if(
isset($_GET["verifikasi"])
){

$result=

$laporan->verifikasi(

$_GET["verifikasi"]

);

if($result){

header(
"Location: ../views/admin/laporan.php"
);

exit;

}

die(
"Gagal verifikasi"
);

}

echo "Controller aktif";

?>