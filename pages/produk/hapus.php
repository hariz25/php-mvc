<?php
require '../../config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT gambar FROM produk WHERE id='$id'"));

if($data['gambar'] != "default.png"){
    unlink("../../uploads/produk/".$data['gambar']);
}

mysqli_query($conn,"DELETE FROM produk WHERE id='$id'");

header("Location: index.php");
exit;