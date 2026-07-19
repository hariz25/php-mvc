<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$data = mysqli_query($conn,"SELECT * FROM merk ORDER BY id DESC");
?>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="m-0">Data Merk</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm">+ Tambah</a>
    </div>

    <div class="card-body">

        <table class="table table-bordered datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Merk</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama_merk'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus merk?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>

        </table>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>