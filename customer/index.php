<?php
session_start();
require '../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>MotoParts Store</title>

<meta name="viewport"
content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{

background:#f4f6f9;

}

.hero{

background:linear-gradient(135deg,#0d6efd,#4d94ff);

padding:90px 0;

color:white;

}

.card{

transition:.3s;

border:none;

border-radius:18px;

}

.card:hover{

transform:translateY(-6px);

box-shadow:0 10px 25px rgba(0,0,0,.15);

}

.navbar{

box-shadow:0 3px 10px rgba(0,0,0,.08);

}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg bg-white">

<div class="container">

<a class="navbar-brand fw-bold"
href="#">

<i class="fas fa-motorcycle"></i>

MotoParts

</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link active"
href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="produk.php">

Produk

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="cart.php">

<i class="fas fa-shopping-cart"></i>

Keranjang

</a>

</li>

</ul>

</div>

</div>

</nav>

<section class="hero">

<div class="container text-center">

<h1 class="display-4 fw-bold">

MotoParts Store

</h1>

<p class="lead">

Pusat Sparepart Motor Berkualitas

</p>

<a href="produk.php"
class="btn btn-warning btn-lg">

Belanja Sekarang

</a>

</div>

</section>

<div class="container mt-5">

<div class="row text-center">

<div class="col-lg-4">

<div class="card p-4 shadow">

<i class="fas fa-box fa-3x text-primary mb-3"></i>

<h4>

Produk Lengkap

</h4>

<p>

Ratusan sparepart motor tersedia.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="card p-4 shadow">

<i class="fas fa-truck fa-3x text-success mb-3"></i>

<h4>

Pengiriman Cepat

</h4>

<p>

Pesanan diproses dengan cepat.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="card p-4 shadow">

<i class="fas fa-money-bill-wave fa-3x text-danger mb-3"></i>

<h4>

Harga Terbaik

</h4>

<p>

Harga bersaing dan terpercaya.

</p>

</div>

</div>

</div>

</div>

<footer class="text-center mt-5 p-4 text-muted">

© <?= date('Y') ?>

MotoParts

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>