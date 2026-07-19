<?php
session_start();

if(!isset($_SESSION['cart'])){

    $_SESSION['cart']=[];

}

$total=0;
?>

<!doctype html>

<html>

<head>

<meta charset="utf-8">

<title>Keranjang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body style="background:#f5f6fa;">

<div class="container mt-5">

<h2 class="mb-4">

Keranjang Belanja

</h2>

<table class="table table-bordered bg-white">

<thead>

<tr>

<th>Produk</th>

<th>Harga</th>

<th>Qty</th>

<th>Subtotal</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

foreach($_SESSION['cart'] as $item){

$sub=$item['harga']*$item['qty'];

$total+=$sub;

?>

<tr>

<td>

<?= $item['nama']; ?>

</td>

<td>

Rp <?= number_format($item['harga'],0,',','.'); ?>

</td>

<td width="180">

<a
href="update_cart.php?id=<?= $item['id']; ?>&aksi=minus"
class="btn btn-sm btn-danger">

-

</a>

<span class="mx-2 fw-bold">

<?= $item['qty']; ?>

</span>

<a
href="update_cart.php?id=<?= $item['id']; ?>&aksi=plus"
class="btn btn-sm btn-success">

+

</a>

</td>

<td>

Rp <?= number_format($sub,0,',','.'); ?>

</td>

<td>

<a

href="hapus_cart.php?id=<?= $item['id']; ?>"

class="btn btn-sm btn-outline-danger"

onclick="return confirm('Hapus produk ini?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php } ?>

<?php if(empty($_SESSION['cart'])){ ?>

<tr>

<td colspan="4" class="text-center">

Keranjang masih kosong

</td>

</tr>

<?php } ?>

</tbody>

<tfoot>

<tr>

<th colspan="3">

Total

</th>

<th>

Rp <?= number_format($total,0,',','.'); ?>

</th>

</tr>

</tfoot>

</table>

<div class="d-flex justify-content-between">

<a href="produk.php"

class="btn btn-secondary">

← Lanjut Belanja

</a>

<a href="checkout.php"

class="btn btn-success">

Checkout →

</a>

</div>

</div>

</body>

</html>