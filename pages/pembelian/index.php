<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$data = mysqli_query($conn,"
SELECT p.*, s.nama_supplier, u.nama
FROM pembelian p
JOIN supplier s ON p.supplier_id = s.id
JOIN users u ON p.user_id = u.id
ORDER BY p.id DESC
");
?>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="m-0">Data Pembelian</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm">+ Pembelian</a>
    </div>

    <div class="card-body">

        <table class="table table-bordered datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Pembelian</th>
                    <th>Supplier</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>User</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['no_pembelian'] ?></td>
                    <td><?= $row['nama_supplier'] ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= rupiah($row['total']) ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td>
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus pembelian?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>

        </table>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>