<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

if (!function_exists('rupiah')) {

    function rupiah($angka)
    {
        return "Rp " . number_format($angka,0,',','.');
    }

}

/* ==========================
   STATISTIK
========================== */

$qProduk = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM produk
"));

$qKategori = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM kategori
"));

$qSupplier = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM supplier
"));

$qPenjualan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM penjualan
"));

$qPembelian = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM pembelian
"));

$qStok = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COALESCE(SUM(stok),0) total
FROM produk
"));

$qHari = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COALESCE(SUM(total),0) total
FROM penjualan
WHERE tanggal=CURDATE()
"));

$qBulan = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COALESCE(SUM(total),0) total
FROM penjualan
WHERE MONTH(tanggal)=MONTH(CURDATE())
AND YEAR(tanggal)=YEAR(CURDATE())
"));

?>

<div class="container-fluid">

<div class="row mb-4">

<div class="col-lg-8">

<div class="card border-0 shadow">

<div class="card-body">

<h2 class="fw-bold">

MotoParts Dashboard

</h2>

<p class="text-muted mb-0">

Sistem Informasi Penjualan Sparepart Motor

</p>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow">

<div class="card-body text-end">

<h5>

<?= $_SESSION['nama']; ?>

</h5>

<span class="badge bg-danger">

<?= $_SESSION['role']; ?>

</span>

<div id="clock" class="mt-2"></div>

</div>

</div>

</div>

</div>

<hr>

<div class="d-flex flex-wrap gap-2 mt-3">

    <a href="../../customer/index.php" class="btn btn-success">
        <i class="fa fa-store"></i>
        Buka Interface Customer
    </a>

    <a href="../laporan/penjualan.php" class="btn btn-primary">
        <i class="fa fa-chart-line"></i>
        Lihat Laporan
    </a>

    <a href="../produk/index.php" class="btn btn-warning text-dark">
        <i class="fa fa-box"></i>
        Kelola Produk
    </a>

</div>

<!-- KPI -->

<div class="row g-3">

<div class="col-lg-3">

<div class="card shadow border-0">

<div class="card-body">

<h6>Total Produk</h6>

<h2 class="fw-bold text-primary">

<?= $qProduk['total']; ?>

</h2>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow border-0">

<div class="card-body">

<h6>Supplier</h6>

<h2 class="fw-bold text-success">

<?= $qSupplier['total']; ?>

</h2>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow border-0">

<div class="card-body">

<h6>Penjualan</h6>

<h2 class="fw-bold text-danger">

<?= $qPenjualan['total']; ?>

</h2>

</div>

</div>

</div>

<div class="col-lg-3">

<div class="card shadow border-0">

<div class="card-body">

<h6>Total Stok</h6>

<h2 class="fw-bold text-warning">

<?= $qStok['total']; ?>

</h2>

</div>

</div>

</div>

</div>

<br>

<div class="row">

<div class="col-lg-4">

<div class="card bg-success text-white border-0 shadow">

<div class="card-body">

<h6>Omzet Hari Ini</h6>

<h3>

<?= rupiah($qHari['total']); ?>

</h3>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card bg-info text-white border-0 shadow">

<div class="card-body">

<h6>Omzet Bulan Ini</h6>

<h3>

<?= rupiah($qBulan['total']); ?>

</h3>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="card border-0 shadow">

<div class="card-body">

<h6>Total Pembelian</h6>

<h3>

<?= $qPembelian['total']; ?>

</h3>

</div>

</div>

</div>

</div>

<!-- QUICK ACTION -->

<div class="card mt-4 shadow border-0">

<div class="card-header bg-white">

<h5 class="mb-0">

Quick Action

</h5>

</div>

<div class="card-body">

<div class="row g-3">

<div class="col-lg-3">

<a href="../produk/tambah.php"
class="btn btn-primary w-100">

Tambah Produk

</a>

</div>

<div class="col-lg-3">

<a href="../supplier/tambah.php"
class="btn btn-success w-100">

Tambah Supplier

</a>

</div>

<div class="col-lg-3">

<a href="../pembelian/tambah.php"
class="btn btn-warning w-100">

Pembelian

</a>

</div>

<div class="col-lg-3">

<a href="../penjualan/tambah.php"
class="btn btn-danger w-100">

Penjualan

</a>

</div>

</div>

</div>

</div>

<script>

function updateClock(){

const now=new Date();

document.getElementById("clock").innerHTML=

now.toLocaleDateString('id-ID')

+"<br>"+

now.toLocaleTimeString('id-ID');

}

setInterval(updateClock,1000);

updateClock();

</script>



<?php require '../../includes/footer.php'; ?>

