<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$data = mysqli_query($conn,"SELECT * FROM supplier ORDER BY id DESC");
?>

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="m-0">Data Supplier</h5>

        <a href="tambah.php" class="btn btn-primary btn-sm">
            + Tambah Supplier
        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped datatable">

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>No Telepon</th>
                    <th>Email</th>
                    <th width="18%">Aksi</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no=1;
            while($row=mysqli_fetch_assoc($data)):
            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $row['nama_supplier'] ?></td>

                    <td><?= $row['alamat'] ?></td>

                    <td><?= $row['telepon'] ?></td>

                    <td><?= $row['email'] ?></td>

                    <td>

                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus supplier?')">

                            Hapus

                        </a>

                    </td>

                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require '../../includes/footer.php'; ?>