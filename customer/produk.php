<?php
session_start();
require '../config/database.php';

$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';

$query = mysqli_query($conn,"
SELECT
produk.*,
kategori.nama_kategori,
merk.nama_merk

FROM produk

LEFT JOIN kategori
ON produk.kategori_id = kategori.id

LEFT JOIN merk
ON produk.merk_id = merk.id

WHERE produk.nama_produk LIKE '%$cari%'

ORDER BY produk.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Produk | MotoParts</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{

background:#f5f6fa;

}

.navbar{

box-shadow:0 2px 10px rgba(0,0,0,.08);

}

.card{

border:none;

border-radius:18px;

transition:.3s;

overflow:hidden;

}

.card:hover{

transform:translateY(-6px);

box-shadow:0 12px 25px rgba(0,0,0,.15);

}

.card img{

height:220px;

object-fit:cover;

}

.price{

font-size:22px;

font-weight:bold;

color:#198754;

}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg bg-white">

<div class="container">

<a href="index.php" class="navbar-brand fw-bold">

<i class="fas fa-motorcycle"></i>

MotoParts

</a>

<div class="ms-auto">

<a href="cart.php" class="btn btn-primary">

<i class="fas fa-shopping-cart"></i>

Keranjang

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="row mb-4">

<div class="col-lg-6">

<h2 class="fw-bold">

Daftar Produk

</h2>

<p class="text-muted">

Silakan pilih sparepart yang dibutuhkan.

</p>

</div>

<div class="col-lg-6">

<form>

<div class="input-group">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari produk..."
value="<?= htmlspecialchars($cari); ?>">

<button class="btn btn-primary">

Cari

</button>

</div>

</form>

</div>

</div>

<div class="row">

<?php while($p=mysqli_fetch_assoc($query)){ ?>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card shadow h-100">

<?php

$gambar = empty($p['gambar'])
? "default.png"
: $p['gambar'];

?>

<img src="../uploads/produk/<?= $gambar; ?>">

<div class="card-body">

<h5>

<?= $p['nama_produk']; ?>

</h5>

<small class="text-muted">

<?= $p['nama_kategori']; ?>

|

<?= $p['nama_merk']; ?>

</small>

<div class="mt-2">

<span class="badge bg-success">

Stok

<?= $p['stok']; ?>

</span>

</div>

<div class="price mt-3">

Rp <?= number_format($p['harga_jual'],0,',','.'); ?>

</div>

</div>

<div class="card-footer bg-white border-0">

<a href="add_cart.php?id=<?= $p['id']; ?>"

class="btn btn-warning w-100">

<i class="fas fa-cart-plus"></i>

Tambah ke Keranjang

</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>