<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$data = mysqli_query($conn,"
SELECT p.*, k.nama_kategori, m.nama_merk, s.nama_supplier
FROM produk p
JOIN kategori k ON p.kategori_id = k.id
JOIN merk m ON p.merk_id = m.id
JOIN supplier s ON p.supplier_id = s.id
ORDER BY p.id DESC
");
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="m-0">Data Produk</h5>
        <a href="tambah.php" class="btn btn-primary btn-sm">+ Tambah</a>
    </div>

    <div class="card-body">

        <table class="table table-bordered datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Merk</th>
                    <th>Supplier</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <img src="../../uploads/produk/<?= $row['gambar'] ?>" width="50">
                    </td>
                    <td><?= $row['kode_produk'] ?></td>
                    <td><?= $row['nama_produk'] ?></td>
                    <td><?= $row['nama_kategori'] ?></td>
                    <td><?= $row['nama_merk'] ?></td>
                    <td><?= $row['nama_supplier'] ?></td>
                    <td><?= rupiah($row['harga_jual']) ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus produk?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>

        </table>

    </div>
</div>

<?php require '../../includes/footer.php'; ?>