<?php
session_start();
require '../config/database.php';

if(!isset($_GET['id'])){

    header("Location: produk.php");
    exit;

}

$id = (int)$_GET['id'];

$produk = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM produk
WHERE id='$id'
"));

if(!$produk){

    header("Location: produk.php");
    exit;

}

if(!isset($_SESSION['cart'])){

    $_SESSION['cart']=[];

}

if(isset($_SESSION['cart'][$id])){

    $_SESSION['cart'][$id]['qty']++;

}else{

    $_SESSION['cart'][$id]=[
        'id'=>$produk['id'],
        'nama'=>$produk['nama_produk'],
        'harga'=>$produk['harga_jual'],
        'gambar'=>$produk['gambar'],
        'qty'=>1
    ];

}

header("Location: cart.php");
exit;