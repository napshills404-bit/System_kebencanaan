<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1">

<title>

Login • Sistem Kebencanaan

</title>

<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

body{

min-height:100vh;

display:flex;

background:

linear-gradient(
135deg,
#eef4f6,
#dce8ec
);

}

/* LEFT */

.left{

width:48%;

padding:80px;

display:flex;

flex-direction:column;

justify-content:center;

}

.logo{

width:70px;

height:70px;

background:#0f766e;

border-radius:20px;

color:white;

font-size:32px;

display:flex;

align-items:center;

justify-content:center;

}

.title{

margin-top:30px;

font-size:44px;

font-weight:700;

color:#16324f;

line-height:1.2;

}

.title span{

color:#0f766e;

}

.desc{

margin-top:25px;

font-size:18px;

color:#64748b;

line-height:1.8;

}

.features{

margin-top:60px;

}

.feature{

display:flex;

gap:20px;

margin-bottom:30px;

}

.circle{

width:55px;

height:55px;

background:white;

border-radius:18px;

display:flex;

justify-content:center;

align-items:center;

box-shadow:

0 8px 20px rgba(0,0,0,.06);

}

.circle svg{

width:24px;

fill:#0f766e;

}

.feature h3{

color:#16324f;

}

.feature p{

color:#64748b;

}

/* RIGHT */

.right{

flex:1;

display:flex;

justify-content:center;

align-items:center;

padding:50px;

}

.card{

width:620px;

background:

rgba(255,255,255,.82);

backdrop-filter:blur(20px);

padding:60px;

border-radius:32px;

box-shadow:

0 20px 60px rgba(0,0,0,.08);

}

.center{

text-align:center;

}

.badge{

width:90px;

height:90px;

margin:auto;

background:#ecf8f7;

border-radius:50%;

display:flex;

justify-content:center;

align-items:center;

font-size:36px;

}

h1{

margin-top:25px;

font-size:42px;

color:#16324f;

}

.sub{

color:#64748b;

margin-top:12px;

margin-bottom:35px;

}

label{

display:block;

margin-bottom:10px;

font-weight:600;

}

input{

width:100%;

padding:18px;

border-radius:16px;

border:1px solid #d6dee5;

margin-bottom:20px;

}

input:focus{

outline:none;

border-color:#0f766e;

}

button{

width:100%;

padding:18px;

border:none;

border-radius:16px;

background:

linear-gradient(
90deg,
#0f766e,
#138a81
);

color:white;

font-size:18px;

cursor:pointer;

}

button:hover{

opacity:.95;

}

/* ROLE */

.roles{

margin-top:35px;

display:grid;

grid-template-columns:

repeat(
3,
1fr
);

gap:14px;

}

.role{

padding:22px;

border:1px solid #e6edf0;

border-radius:18px;

cursor:pointer;

text-align:center;

transition:.2s;

background:white;

}

.role:hover{

border-color:#0f766e;

transform:translateY(-2px);

}

.role.active{

background:#0f766e;

color:white;

}

.role svg{

width:26px;

height:26px;

margin-bottom:12px;

fill:currentColor;

}

.hidden{

display:none;

}

.error{

background:#fff3f3;

color:#c62828;

padding:14px;

border-radius:12px;

margin-bottom:20px;

}

@media(max-width:1000px){

.left{

display:none;

}

.card{

width:100%;

padding:35px;

}

.roles{

grid-template-columns:1fr;

}

}

</style>

</head>

<body>

<div class="left">

<div class="logo">

🛡

</div>

<div class="title">

Sistem Pemantauan

<br>

<span>

Kebencanaan & Mitigasi

</span>

</div>

<div class="desc">

Platform terpadu untuk pelaporan, pemantauan, dan pengelolaan kondisi kebencanaan.

</div>

<div class="features">

<div class="feature">

<div class="circle">📍</div>

<div>

<h3>Pemantauan</h3>

<p>Informasi kondisi wilayah.</p>

</div>

</div>

<div class="feature">

<div class="circle">📄</div>

<div>

<h3>Pelaporan</h3>

<p>Laporan masyarakat real-time.</p>

</div>

</div>

<div class="feature">

<div class="circle">🛡</div>

<div>

<h3>Mitigasi</h3>

<p>Panduan kesiapsiagaan.</p>

</div>

</div>

</div>

</div>

<div class="right">

<div class="card">

<div class="center">

<div class="badge">

🛡

</div>

<h1>

Selamat Datang

</h1>

<div class="sub">

Pilih akses dan masuk ke sistem

</div>

</div>

<?php if(isset($_GET["error"])): ?>

<div class="error">

Username atau password salah

</div>

<?php endif; ?>

<form
method="POST"
action="../controllers/LoginController.php">

<input
type="hidden"
name="role"
id="role"
value="admin">

<label>

Username

</label>

<input
name="username"
required>

<label>

Password

</label>

<input
type="password"
name="password"
required>

<div class="roles">

<div
class="role active"
onclick="setRole(this,'admin')">

<div>Admin</div>

</div>

<div
class="role"
onclick="setRole(this,'petugas')">

<div>Petugas</div>

</div>

<div
class="role"
onclick="setRole(this,'masyarakat')">

<div>Masyarakat</div>

</div>

</div>

<br>

<button>

Masuk

</button>

</form>

</div>

</div>

<script>

function setRole(
el,
role
){

document
.querySelectorAll(".role")
.forEach(
x=>
x.classList.remove("active")
);

el
.classList
.add("active");

document
.getElementById("role")
.value=
role;

}

</script>

</body>

</html>