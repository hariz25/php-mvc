<?php
require '../../config/database.php';

$id = $_GET['id'];

// Cek apakah merk masih dipakai produk
$cek = mysqli_query($conn,"
SELECT id
FROM produk
WHERE merk_id='$id'
LIMIT 1
");

if(mysqli_num_rows($cek)>0){

echo "<script>
alert('Merk tidak bisa dihapus karena masih digunakan oleh produk.');
window.location='index.php';
</script>";

exit;

}

mysqli_query($conn,"
DELETE FROM merk
WHERE id='$id'
");

echo "<script>
alert('Merk berhasil dihapus.');
window.location='index.php';
</script>";