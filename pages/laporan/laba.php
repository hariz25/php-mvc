<?php
require '../../includes/header.php';
require '../../includes/sidebar.php';

$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

$wherePenjualan = "";
$wherePembelian = "";

if($tgl_awal != "" && $tgl_akhir != ""){
    $wherePenjualan = "WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
    $wherePembelian = "WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

$qPenjualan = mysqli_query($conn,"
SELECT COALESCE(SUM(total),0) AS total_penjualan
FROM penjualan
$wherePenjualan
");

$qPembelian = mysqli_query($conn,"
SELECT COALESCE(SUM(total),0) AS total_pembelian
FROM pembelian
$wherePembelian
");

$penjualan = mysqli_fetch_assoc($qPenjualan);
$pembelian = mysqli_fetch_assoc($qPembelian);

$totalPenjualan = $penjualan['total_penjualan'];
$totalPembelian = $pembelian['total_pembelian'];
$totalLaba = $totalPenjualan - $totalPembelian;

$persen = 0;

if($totalPembelian > 0){
    $persen = ($totalLaba / $totalPembelian) * 100;
}
?>

<div class="card">

    <div class="card-header">

        <h4>Laporan Laba</h4>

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

                    <a href="laba.php" class="btn btn-secondary">

                        Reset

                    </a>

                </div>

            </div>

        </form>

        <hr>

        <div class="row">

            <div class="col-md-4">

                <div class="card border-success">

                    <div class="card-body text-center">

                        <h6>Total Penjualan</h6>

                        <h3 class="text-success">

                            <?= rupiah($totalPenjualan); ?>

                        </h3>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-danger">

                    <div class="card-body text-center">

                        <h6>Total Pembelian</h6>

                        <h3 class="text-danger">

                            <?= rupiah($totalPembelian); ?>

                        </h3>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-primary">

                    <div class="card-body text-center">

                        <h6>Total Laba</h6>

                        <h3 class="text-primary">

                            <?= rupiah($totalLaba); ?>

                        </h3>

                    </div>

                </div>

            </div>

        </div>

        <br>

        <div class="alert alert-info">

            <b>Persentase Keuntungan :</b>

            <?= number_format($persen,2) ?> %

        </div>

    </div>

</div>

<?php require '../../includes/footer.php'; ?>