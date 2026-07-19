<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$data = mysqli_query($conn,"
SELECT p.*, u.nama
FROM penjualan p
JOIN users u ON p.user_id = u.id
ORDER BY p.id DESC
");
?>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="m-0">Data Penjualan</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm">+ Penjualan</a>
    </div>

    <div class="card-body">

        <table class="table table-bordered datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Penjualan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                    <th>User</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['no_penjualan'] ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['nama_pelanggan'] ?></td>
                    <td><?= rupiah($row['total']) ?></td>
                    <td><?= rupiah($row['bayar']) ?></td>
                    <td><?= rupiah($row['kembalian']) ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td>
                        <a href="struk.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Struk</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus transaksi?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>

        </table>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>