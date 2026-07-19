<?php
session_start();

if(!isset($_SESSION['cart']) || count($_SESSION['cart'])==0){

    header("Location: produk.php");
    exit;

}

$total=0;

foreach($_SESSION['cart'] as $item){

    $total += $item['harga']*$item['qty'];

}

?>

<!doctype html>

<html>

<head>

<meta charset="utf-8">

<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f6fa;">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-7">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

<h4>

Checkout

</h4>

</div>

<div class="card-body">

<form action="proses_checkout.php" method="POST">

<div class="mb-3">

<label>

Nama Pembeli

</label>

<input

type="text"

name="nama"

class="form-control"

required>

</div>

<div class="mb-3">

<label>

Nomor HP

</label>

<input

type="text"

name="hp"

class="form-control">

</div>

<div class="mb-3">

<label>

Alamat

</label>

<textarea

name="alamat"

class="form-control"

rows="3"></textarea>

</div>

<div class="mb-3">

<label>

Metode Pembayaran

</label>

<select

name="metode"

class="form-select">

<option>Cash</option>

<option>Transfer</option>

<option>QRIS</option>

</select>

</div>

<hr>

<h3>

Total :

Rp <?= number_format($total,0,',','.'); ?>

</h3>

<button

class="btn btn-success btn-lg w-100">

Checkout Sekarang

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>