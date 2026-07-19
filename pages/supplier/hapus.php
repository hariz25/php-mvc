<?php
require '../../config/database.php';

$id = $_GET['id'];

// Cek apakah supplier masih dipakai pada pembelian
$cek = mysqli_query($conn, "
SELECT id
FROM pembelian
WHERE supplier_id='$id'
LIMIT 1
");

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
        alert('Supplier tidak dapat dihapus karena masih digunakan pada data pembelian.');
        window.location='index.php';
    </script>
    ";
    exit;
}

// Hapus supplier
$hapus = mysqli_query($conn, "
DELETE FROM supplier
WHERE id='$id'
");

if($hapus){

    echo "
    <script>
        alert('Supplier berhasil dihapus.');
        window.location='index.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Gagal menghapus supplier.');
        window.location='index.php';
    </script>
    ";

}