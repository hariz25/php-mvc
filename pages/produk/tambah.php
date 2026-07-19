<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$kategori = mysqli_query($conn,"SELECT * FROM kategori");
$merk = mysqli_query($conn,"SELECT * FROM merk");
$supplier = mysqli_query($conn,"SELECT * FROM supplier");

function kodeProduk($conn){
    $q = mysqli_query($conn,"SELECT MAX(id) as id FROM produk");
    $d = mysqli_fetch_assoc($q);
    return "PRD".str_pad($d['id']+1,3,"0",STR_PAD_LEFT);
}

if(isset($_POST['simpan'])){

    $kode = kodeProduk($conn);
    $nama = $_POST['nama_produk'];
    $kategori_id = $_POST['kategori_id'];
    $merk_id = $_POST['merk_id'];
    $supplier_id = $_POST['supplier_id'];
    $beli = $_POST['harga_beli'];
    $jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp,"../../uploads/produk/".$gambar);

    mysqli_query($conn,"
        INSERT INTO produk
        (kode_produk,nama_produk,kategori_id,merk_id,supplier_id,harga_beli,harga_jual,stok,gambar,deskripsi)
        VALUES
        ('$kode','$nama','$kategori_id','$merk_id','$supplier_id','$beli','$jual','$stok','$gambar','$deskripsi')
    ");

    echo "<script>alert('Produk ditambah');window.location='index.php';</script>";
}
?>

<div class="card">
    <div class="card-header">Tambah Produk</div>

    <div class="card-body">

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-control" required>
                    <?php while($k=mysqli_fetch_assoc($kategori)) : ?>
                        <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Merk</label>
                <select name="merk_id" class="form-control" required>
                    <?php while($m=mysqli_fetch_assoc($merk)) : ?>
                        <option value="<?= $m['id'] ?>"><?= $m['nama_merk'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control" required>
                    <?php while($s=mysqli_fetch_assoc($supplier)) : ?>
                        <option value="<?= $s['id'] ?>"><?= $s['nama_supplier'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="row">

                <div class="col">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" required>
                </div>

                <div class="col">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" required>
                </div>

            </div>

            <div class="mb-3 mt-2">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Gambar</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control"></textarea>
            </div>

            <button class="btn btn-primary" name="simpan">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>