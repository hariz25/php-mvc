<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

if(isset($_POST['simpan'])){

    $nama=$_POST['nama_supplier'];
    $alamat=$_POST['alamat'];
    $telepon=$_POST['telepon'];
    $email=$_POST['email'];

    mysqli_query($conn,"
    INSERT INTO supplier
    (nama_supplier,alamat,telepon,email)
    VALUES
    ('$nama','$alamat','$telepon','$email')
    ");

    echo "
    <script>
    alert('Supplier berhasil ditambahkan');
    window.location='index.php';
    </script>
    ";

}
?>

<div class="card">

<div class="card-header">

Tambah Supplier

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nama Supplier</label>

<input
type="text"
name="nama_supplier"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"
rows="3"
required></textarea>

</div>

<div class="mb-3">

<label>No Telepon</label>

<input
type="text"
name="telepon"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control">

</div>

<button
type="submit"
name="simpan"
class="btn btn-primary">

Simpan

</button>

<a
href="index.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

<?php require '../../includes/footer.php'; ?>