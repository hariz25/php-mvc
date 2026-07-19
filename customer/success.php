<?php
$invoice = $_GET['invoice'];
?>

<!doctype html>

<html>

<head>

<meta charset="utf-8">

<title>Pesanan Berhasil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f6fa;">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow border-0">

<div class="card-body text-center p-5">

<h1 class="text-success">

✅

</h1>

<h3>

Pesanan Berhasil

</h3>

<p>

Nomor Invoice

</p>

<h4>

<?= htmlspecialchars($invoice); ?>

</h4>

<a href="produk.php"

class="btn btn-primary mt-3">

Belanja Lagi

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>