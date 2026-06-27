<?php

require_once "config/Database.php";

$db = new Database();

$conn = $db->connect();

$total =
$conn
->query(
"SELECT COUNT(*) total FROM bencana"
)
->fetch_assoc()["total"];

$laporan =
$conn
->query(
"SELECT COUNT(*) total FROM laporan_bencana"
)
->fetch_assoc()["total"];

$mitigasi =
$conn
->query(
"SELECT COUNT(*) total FROM mitigasi"
)
->fetch_assoc()["total"];

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Sistem Pemantauan Kebencanaan

</title>

<style>

*{

margin:0;

padding:0;

box-sizing:border-box;

font-family:Arial;

}

body{

background:#f5f7fa;

}

/* NAVBAR */

nav{

background:#1565c0;

padding:18px;

display:flex;

justify-content:space-between;

align-items:center;

flex-wrap:wrap;

gap:10px;

}

.logo{

color:white;

font-size:22px;

font-weight:bold;

}

.menu{

display:flex;

gap:20px;

flex-wrap:wrap;

}

.menu a{

color:white;

text-decoration:none;

}

/* HERO */

.hero{

padding:80px 20px;

text-align:center;

background:

linear-gradient(
90deg,
#1565c0,
#42a5f5
);

color:white;

}

.hero h1{

font-size:42px;

margin-bottom:15px;

}

/* SECTION */

.section{

padding:40px 20px;

max-width:1400px;

margin:auto;

}

/* CARD */

.cards{

display:grid;

grid-template-columns:

repeat(
3,
1fr
);

gap:20px;

}

.card{

background:white;

padding:30px;

border-radius:10px;

text-align:center;

}

/* MENU */

.quick{

display:grid;

grid-template-columns:

repeat(
4,
1fr
);

gap:20px;

}

.quick a{

background:white;

padding:25px;

text-align:center;

text-decoration:none;

border-radius:10px;

color:black;

}

/* MAP */

iframe{

width:100%;

height:500px;

border:none;

border-radius:12px;

}

/* FOOTER */

footer{

background:#1565c0;

color:white;

text-align:center;

padding:20px;

}

/* RESPONSIVE */

@media(max-width:900px){

.cards{

grid-template-columns:

1fr;

}

.quick{

grid-template-columns:

1fr 1fr;

}

.hero h1{

font-size:30px;

}

}

@media(max-width:600px){

nav{

flex-direction:column;

}

.menu{

justify-content:center;

}

.quick{

grid-template-columns:

1fr;

}

.hero{

padding:50px 20px;

}

.hero h1{

font-size:24px;

}

iframe{

height:350px;

}

}

</style>

</head>

<body>

<nav>

<div class="logo">

Sistem Kebencanaan

</div>

<div class="menu">

<a href="index.php">

Beranda

</a>

<a href="views/user/map.php">

Peta

</a>

<a href="views/user/lapor.php">

Lapor

</a>

<a href="views/admin/bencana.php">

Admin

</a>

</div>

</nav>

<div class="hero">

<h1>

Sistem Pemantauan Kebencanaan dan Mitigasi Wilayah

</h1>

<p>

Monitoring • Pelaporan • Mitigasi

</p>

</div>

<div class="section">

<h2>

Statistik

</h2>

<br>

<div class="cards">

<div class="card">

<h1>

<?= $total ?>

</h1>

<p>

Data Bencana

</p>

</div>

<div class="card">

<h1>

<?= $laporan ?>

</h1>

<p>

Laporan Masuk

</p>

</div>

<div class="card">

<h1>

<?= $mitigasi ?>

</h1>

<p>

Mitigasi

</p>

</div>

</div>

</div>

<div class="section">

<h2>

Akses Cepat

</h2>

<br>

<div class="quick">

<a href="views/user/map.php">

Lihat Peta

</a>

<a href="views/user/lapor.php">

Laporkan

</a>

<a href="views/admin/laporan.php">

Verifikasi

</a>

<a href="views/admin/mitigasi.php">

Mitigasi

</a>

</div>

</div>

<div class="section">

<h2>

Preview Peta

</h2>

<br>

<iframe
src="views/user/map.php">

</iframe>

</div>

<footer>

© Sistem Kebencanaan 2026

</footer>

</body>

</html>