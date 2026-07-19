<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");

    echo "<script>
        alert('Data berhasil ditambahkan');
        window.location='index.php';
    </script>";
}
?>

<div class="card">
    <div class="card-header">
        Tambah Kategori
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary">
                Simpan
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>