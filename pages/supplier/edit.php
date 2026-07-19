<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$id=$_GET['id'];

$data=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM supplier
WHERE id='$id'
"));

if(isset($_POST['update'])){

    $nama=$_POST['nama_supplier'];
    $alamat=$_POST['alamat'];
    $telepon=$_POST['telepon'];
    $email=$_POST['email'];

    mysqli_query($conn,"
    UPDATE supplier SET

    nama_supplier='$nama',
    alamat='$alamat',
    telepon='$telepon',
    email='$email'

    WHERE id='$id'
    ");

    echo "
    <script>
    alert('Supplier berhasil diupdate');
    window.location='index.php';
    </script>
    ";

}
?>

<div class="card">

<div class="card-header">

Edit Supplier

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nama Supplier</label>

<input
type="text"
name="nama_supplier"
class="form-control"
value="<?= $data['nama_supplier']; ?>"
required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"
rows="3"><?= $data['alamat']; ?></textarea>

</div>

<div class="mb-3">

<label>No Telepon</label>

<input
type="text"
name="telepon"
class="form-control"
value="<?= $data['telepon']; ?>">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= $data['email']; ?>">

</div>

<button
type="submit"
name="update"
class="btn btn-primary">

Update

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