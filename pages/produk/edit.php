<?php
require '../../includes/auth.php';
require '../../config/database.php';
require '../../includes/header.php';
require '../../includes/sidebar.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM produk WHERE id='$id'
"));

if(!$data){
    echo "<script>
    alert('Produk tidak ditemukan');
    location='index.php';
    </script>";
    exit;
}

$kategori = mysqli_query($conn,"SELECT * FROM kategori");
$merk     = mysqli_query($conn,"SELECT * FROM merk");
$supplier = mysqli_query($conn,"SELECT * FROM supplier");

if(isset($_POST['update'])){

    $kode = $_POST['kode_produk'];
    $nama = $_POST['nama_produk'];
    $kategori_id = $_POST['kategori_id'];
    $merk_id = $_POST['merk_id'];
    $supplier_id = $_POST['supplier_id'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $data['gambar'];

    if($_FILES['gambar']['name'] != ""){

        if($gambar != "default.png"){
            @unlink("../../uploads/produk/".$gambar);
        }

        $gambar = time()."_".$_FILES['gambar']['name'];

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../../uploads/produk/".$gambar
        );
    }

    mysqli_query($conn,"
    UPDATE produk SET

    kode_produk='$kode',
    nama_produk='$nama',
    kategori_id='$kategori_id',
    merk_id='$merk_id',
    supplier_id='$supplier_id',
    harga_beli='$harga_beli',
    harga_jual='$harga_jual',
    stok='$stok',
    gambar='$gambar',
    deskripsi='$deskripsi'

    WHERE id='$id'
    ");

    echo "<script>
    alert('Produk berhasil diupdate');
    location='index.php';
    </script>";
}
?>

<div class="container-fluid">

<div class="card shadow">

<div class="card-header">
<h4>Edit Produk</h4>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Kode Produk</label>
<input type="text" name="kode_produk" class="form-control"
value="<?= $data['kode_produk']; ?>" required>
</div>

<div class="mb-3">
<label>Nama Produk</label>
<input type="text" name="nama_produk" class="form-control"
value="<?= $data['nama_produk']; ?>" required>
</div>

<div class="mb-3">
<label>Kategori</label>
<select name="kategori_id" class="form-control">

<?php while($k=mysqli_fetch_assoc($kategori)){ ?>

<option
value="<?= $k['id']; ?>"
<?= $k['id']==$data['kategori_id']?'selected':''; ?>>

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>
</div>

<div class="mb-3">
<label>Merk</label>

<select name="merk_id" class="form-control">

<?php while($m=mysqli_fetch_assoc($merk)){ ?>

<option
value="<?= $m['id']; ?>"
<?= $m['id']==$data['merk_id']?'selected':''; ?>>

<?= $m['nama_merk']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">
<label>Supplier</label>

<select name="supplier_id" class="form-control">

<?php while($s=mysqli_fetch_assoc($supplier)){ ?>

<option
value="<?= $s['id']; ?>"
<?= $s['id']==$data['supplier_id']?'selected':''; ?>>

<?= $s['nama_supplier']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="row">

<div class="col-md-6">

<label>Harga Beli</label>

<input
type="number"
name="harga_beli"
class="form-control"
value="<?= $data['harga_beli']; ?>">

</div>

<div class="col-md-6">

<label>Harga Jual</label>

<input
type="number"
name="harga_jual"
class="form-control"
value="<?= $data['harga_jual']; ?>">

</div>

</div>

<div class="mt-3">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
value="<?= $data['stok']; ?>">

</div>

<div class="mt-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="4"><?= $data['deskripsi']; ?></textarea>

</div>

<div class="mt-3">

<label>Gambar Lama</label><br>

<img
src="../../uploads/produk/<?= $data['gambar']; ?>"
width="150"
class="img-thumbnail">

</div>

<div class="mt-3">

<label>Ganti Gambar</label>

<input
type="file"
name="gambar"
class="form-control">

</div>

<div class="mt-4">

<button
type="submit"
name="update"
class="btn btn-primary">

Update Produk

</button>

<a
href="index.php"
class="btn btn-secondary">

Kembali

</a>

</div>

</form>

</div>

</div>

</div>

<?php require '../../includes/footer.php'; ?>