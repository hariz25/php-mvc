<div class="sidebar">

<div class="logo">

<i class="fa-solid fa-motorcycle"></i>

MotoParts

</div>

<a href="../dashboard/index.php">
<i class="fa-solid fa-house"></i>
 Dashboard
</a>

<a href="../kategori/index.php">
<i class="fa-solid fa-layer-group"></i>
 Kategori
</a>

<a href="../merk/index.php">
<i class="fa-solid fa-tags"></i>
 Merk
</a>

<a href="../supplier/index.php">
<i class="fa-solid fa-truck"></i>
 Supplier
</a>

<a href="../produk/index.php">
<i class="fa-solid fa-box"></i>
 Produk
</a>

<a href="../pembelian/index.php">
<i class="fa-solid fa-cart-plus"></i>
 Pembelian
</a>

<a href="../penjualan/index.php">
<i class="fa-solid fa-cash-register"></i>
 Penjualan
</a>

<a href="../laporan/penjualan.php">
<i class="fa-solid fa-chart-column"></i>
 Laporan
</a>

<a href="../../logout.php">
<i class="fa-solid fa-right-from-bracket"></i>
 Logout
</a>

</div>

<div class="content">

<div class="topbar d-flex justify-content-between align-items-center">

<h4 class="m-0">
MotoParts Management System
</h4>

<div>

<b><?= $_SESSION['nama']; ?></b>

<span class="badge bg-danger ms-2">

<?= $_SESSION['role']; ?>

</span>

</div>

</div>