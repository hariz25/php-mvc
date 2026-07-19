<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$produk = mysqli_query($conn,"SELECT * FROM produk");

function noPenjualan($conn){
    $q = mysqli_query($conn,"SELECT MAX(id) as id FROM penjualan");
    $d = mysqli_fetch_assoc($q);
    return "PJ".date("Ymd").str_pad($d['id']+1,4,"0",STR_PAD_LEFT);
}

if(isset($_POST['simpan'])){

    $no = noPenjualan($conn);
    $tanggal = date('Y-m-d');
    $pelanggan = $_POST['nama_pelanggan'];
    $bayar = $_POST['bayar'];
    $user_id = $_SESSION['id_user'];

    $produk_id = $_POST['produk_id'];
    $qty = $_POST['qty'];

    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id='$produk_id'"));

    $harga = $p['harga_jual'];
    $subtotal = $harga * $qty;

    $total = $subtotal;
    $kembalian = $bayar - $total;

    if($p['stok'] < $qty){
        echo "<script>alert('Stok tidak cukup');history.back();</script>";
        exit;
    }

    mysqli_query($conn,"
        INSERT INTO penjualan(no_penjualan,tanggal,nama_pelanggan,total,bayar,kembalian,user_id)
        VALUES('$no','$tanggal','$pelanggan','$total','$bayar','$kembalian','$user_id')
    ");

    $id_penjualan = mysqli_insert_id($conn);

    mysqli_query($conn,"
        INSERT INTO detail_penjualan(penjualan_id,produk_id,qty,harga,subtotal)
        VALUES('$id_penjualan','$produk_id','$qty','$harga','$subtotal')
    ");

    mysqli_query($conn,"
        UPDATE produk SET stok = stok - $qty WHERE id='$produk_id'
    ");

    echo "<script>alert('Transaksi berhasil');window.location='index.php';</script>";
}
?>

<div class="card">
    <div class="card-header">Kasir Penjualan</div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" value="Umum">
            </div>

            <div class="mb-3">
                <label>Produk</label>
                <select name="produk_id" class="form-control" required>
                    <?php while($p=mysqli_fetch_assoc($produk)) : ?>
                        <option value="<?= $p['id'] ?>">
                            <?= $p['nama_produk'] ?> | Stok: <?= $p['stok'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Qty</label>
                <input type="number" name="qty" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Bayar</label>
                <input type="number" name="bayar" class="form-control" required>
            </div>

            <button class="btn btn-primary" name="simpan">Proses</button>

        </form>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>