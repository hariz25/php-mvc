<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM kategori WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama' WHERE id='$id'");

    echo "<script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>";
}
?>

<div class="card">
    <div class="card-header">
        Edit Kategori
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control"
                       value="<?= $row['nama_kategori'] ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-primary">
                Update
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>