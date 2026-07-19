<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

$sql = "
SELECT p.*, s.nama_supplier
FROM pembelian p
LEFT JOIN supplier s ON p.supplier_id = s.id
";

if($tgl_awal != '' && $tgl_akhir != ''){
    $sql .= " WHERE p.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$sql .= " ORDER BY p.tanggal DESC";

$data = mysqli_query($conn, $sql);

$total = 0;
?>

<div class="card">

    <div class="card-header">
        <h4>Laporan Pembelian</h4>
    </div>

    <div class="card-body">

        <form method="GET">

            <div class="row">

                <div class="col-md-4">

                    <label>Tanggal Awal</label>

                    <input
                        type="date"
                        name="tgl_awal"
                        class="form-control"
                        value="<?= $tgl_awal ?>">

                </div>

                <div class="col-md-4">

                    <label>Tanggal Akhir</label>

                    <input
                        type="date"
                        name="tgl_akhir"
                        class="form-control"
                        value="<?= $tgl_akhir ?>">

                </div>

                <div class="col-md-4">

                    <label>&nbsp;</label><br>

                    <button class="btn btn-primary">
                        Filter
                    </button>

                    <a href="pembelian.php" class="btn btn-secondary">
                        Reset
                    </a>

                </div>

            </div>

        </form>

        <hr>

        <table class="table table-bordered table-striped datatable">

            <thead>

                <tr>

                    <th>No</th>
                    <th>No Pembelian</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Total</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $no = 1;

            while($row = mysqli_fetch_assoc($data)):

            $total += $row['total'];

            ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $row['no_pembelian'] ?></td>

                    <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>

                    <td><?= $row['nama_supplier'] ?></td>

                    <td><?= rupiah($row['total']) ?></td>

                </tr>

            <?php endwhile; ?>

            </tbody>

            <tfoot>

                <tr>

                    <th colspan="4" class="text-end">

                        Grand Total

                    </th>

                    <th>

                        <?= rupiah($total) ?>

                    </th>

                </tr>

            </tfoot>

        </table>

    </div>

</div>

<?php require '../../includes/footer.php'; ?>