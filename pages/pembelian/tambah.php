<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$supplier = mysqli_query($conn,"SELECT * FROM supplier");
$produk = mysqli_query($conn,"SELECT * FROM produk");

function noPembelian($conn){
    $q = mysqli_query($conn,"SELECT MAX(id) as id FROM pembelian");
    $d = mysqli_fetch_assoc($q);
    return "PB".date("Ymd").str_pad($d['id']+1,4,"0",STR_PAD_LEFT);
}

if(isset($_POST['simpan'])){

    $no = noPembelian($conn);
    $supplier_id = $_POST['supplier_id'];
    $tanggal = date('Y-m-d');
    $user_id = $_SESSION['id_user'];

    $produk_id = $_POST['produk_id'];
    $qty = $_POST['qty'];
    $harga = $_POST['harga'];

    $subtotal = $qty * $harga;
    $total = $subtotal;

    mysqli_query($conn,"
        INSERT INTO pembelian(no_pembelian,supplier_id,tanggal,total,user_id)
        VALUES('$no','$supplier_id','$tanggal','$total','$user_id')
    ");

    $pembelian_id = mysqli_insert_id($conn);

    mysqli_query($conn,"
        INSERT INTO detail_pembelian(pembelian_id,produk_id,qty,harga,subtotal)
        VALUES('$pembelian_id','$produk_id','$qty','$harga','$subtotal')
    ");

    mysqli_query($conn,"
        UPDATE produk SET stok = stok + $qty WHERE id='$produk_id'
    ");

    echo "<script>alert('Pembelian berhasil');window.location='index.php';</script>";
}
?>

<div class="card">
    <div class="card-header">Tambah Pembelian</div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control" required>
                    <?php while($s=mysqli_fetch_assoc($supplier)) : ?>
                        <option value="<?= $s['id'] ?>"><?= $s['nama_supplier'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Produk</label>
                <select name="produk_id" class="form-control" required>
                    <?php while($p=mysqli_fetch_assoc($produk)) : ?>
                        <option value="<?= $p['id'] ?>"><?= $p['nama_produk'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Qty</label>
                <input type="number" name="qty" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Harga Beli</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <button class="btn btn-primary" name="simpan">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>