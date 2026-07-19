<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: produk.php");
    exit;
}

$nama = mysqli_real_escape_string($conn, $_POST['nama']);

$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['harga'] * $item['qty'];
}

/* ===========================
   GENERATE NO PENJUALAN
=========================== */

$no_penjualan = "PJ" . date("YmdHis");

/* ===========================
   USER CUSTOMER
=========================== */

$user_id = 1;

/* ===========================
   SIMPAN PENJUALAN
=========================== */

mysqli_query($conn, "
INSERT INTO penjualan
(
    no_penjualan,
    tanggal,
    nama_pelanggan,
    total,
    bayar,
    kembalian,
    user_id
)
VALUES
(
    '$no_penjualan',
    CURDATE(),
    '$nama',
    '$total',
    '$total',
    '0',
    '$user_id'
)
");

$penjualan_id = mysqli_insert_id($conn);

/* ===========================
   DETAIL PENJUALAN
=========================== */

foreach ($_SESSION['cart'] as $item) {

    $produk_id = $item['id'];
    $qty = $item['qty'];
    $harga = $item['harga'];
    $subtotal = $qty * $harga;

    mysqli_query($conn, "
    INSERT INTO detail_penjualan
    (
        penjualan_id,
        produk_id,
        qty,
        harga,
        subtotal
    )
    VALUES
    (
        '$penjualan_id',
        '$produk_id',
        '$qty',
        '$harga',
        '$subtotal'
    )
    ");

    mysqli_query($conn, "
    UPDATE produk
    SET stok = stok - '$qty'
    WHERE id='$produk_id'
    ");

}

unset($_SESSION['cart']);

header("Location: success.php?invoice=".$no_penjualan);
exit;