<?php
require '../../config/database.php';

$id = $_GET['id'];

$penjualan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM penjualan WHERE id='$id'
"));

$detail = mysqli_query($conn,"
SELECT d.*, p.nama_produk
FROM detail_penjualan d
JOIN produk p ON d.produk_id = p.id
WHERE d.penjualan_id='$id'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Struk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body onload="window.print()">

<div class="container mt-4">

<h4>MotoParts</h4>
<p>No: <?= $penjualan['no_penjualan'] ?></p>
<p>Tanggal: <?= $penjualan['tanggal'] ?></p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>
        <?php while($d=mysqli_fetch_assoc($detail)) : ?>
        <tr>
            <td><?= $d['nama_produk'] ?></td>
            <td><?= $d['qty'] ?></td>
            <td><?= rupiah($d['harga']) ?></td>
            <td><?= rupiah($d['subtotal']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<h5>Total: <?= rupiah($penjualan['total']) ?></h5>
<h5>Bayar: <?= rupiah($penjualan['bayar']) ?></h5>
<h5>Kembalian: <?= rupiah($penjualan['kembalian']) ?></h5>

</div>

</body>
</html>