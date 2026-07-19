<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$id = $_GET['id'];

$pembelian = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT p.*, s.nama_supplier, u.nama
FROM pembelian p
JOIN supplier s ON p.supplier_id = s.id
JOIN users u ON p.user_id = u.id
WHERE p.id='$id'
"));

$detail = mysqli_query($conn,"
SELECT d.*, pr.nama_produk
FROM detail_pembelian d
JOIN produk pr ON d.produk_id = pr.id
WHERE d.pembelian_id='$id'
");
?>

<div class="card">

<div class="card-header">
    Detail Pembelian - <?= $pembelian['no_pembelian'] ?>
</div>

<div class="card-body">

    <p>Supplier: <b><?= $pembelian['nama_supplier'] ?></b></p>
    <p>Tanggal: <b><?= $pembelian['tanggal'] ?></b></p>
    <p>User: <b><?= $pembelian['nama'] ?></b></p>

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

</div>

</div>

<?php require '../../includes/footer.php'; ?>