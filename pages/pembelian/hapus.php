<?php

require '../../config/database.php';

$id = $_GET['id'];

$detail = mysqli_query($conn,"SELECT * FROM detail_pembelian WHERE pembelian_id='$id'");

while($d=mysqli_fetch_assoc($detail)){
    mysqli_query($conn,"
        UPDATE produk SET stok = stok - {$d['qty']}
        WHERE id='{$d['produk_id']}'
    ");
}

mysqli_query($conn,"DELETE FROM pembelian WHERE id='$id'");

header("Location: index.php");
exit;