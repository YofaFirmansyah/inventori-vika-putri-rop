<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Small Boxes (Stat box) -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $totalBahanBaku ?></h3>
                <p>Total Bahan Baku</p>
            </div>
            <div class="icon">
                <i class="fas fa-box"></i>
            </div>
            <a href="<?= base_url('bahanbaku') ?>" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $stokMasukBulanIni ?></h3>
                <p>Stok Masuk (Bulan Ini)</p>
            </div>
            <div class="icon">
                <i class="fas fa-arrow-circle-down"></i>
            </div>
            <a href="<?= base_url('stokmasuk') ?>" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $stokKeluarBulanIni ?></h3>
                <p>Stok Keluar (Bulan Ini)</p>
            </div>
            <div class="icon">
                <i class="fas fa-arrow-circle-up"></i>
            </div>
            <a href="<?= base_url('stokkeluar') ?>" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= $totalKekuranganStok ?></h3>
                <p>Status Kekurangan Stok (Stok <= ROP)</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <a href="<?= base_url('bahanbaku') ?>" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Kuantitas Stok Bahan Baku</h3>
            </div>
            <div class="card-body">
                <canvas id="stokChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">Status Kondisi Stok Terhadap ROP</h3>
            </div>
            <div class="card-body">
                <canvas id="kondisiChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="row">
    <div class="col-md-12">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Tren Pembelian vs Pemakaian Produksi (6 Bulan Terakhir)</h3>
            </div>
            <div class="card-body">
                <canvas id="usageTrendChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- ChartJS -->
<script src="<?= base_url('adminlte/plugins/chart.js/Chart.min.js') ?>"></script>
<script>
    $(function () {
        // Bar Chart - Kuantitas Stok Bahan Baku
        var stokChartCanvas = $('#stokChart').get(0).getContext('2d')
        var stokChartData = {
            labels  : <?= $stokLabels ?>,
            datasets: [
                {
                    label               : 'Sisa Stok',
                    backgroundColor     : <?= $stokColors ?>,
                    borderColor         : <?= $stokColors ?>,
                    data                : <?= $stokData ?>
                }
            ]
        }
        var stokChartOptions = {
            responsive              : true,
            maintainAspectRatio     : false,
            datasetFill             : false
        }
        new Chart(stokChartCanvas, {
            type: 'bar',
            data: stokChartData,
            options: stokChartOptions
        })

        // Doughnut Chart - Status Kondisi Stok
        var kondisiChartCanvas = $('#kondisiChart').get(0).getContext('2d')
        var kondisiData        = {
            labels: [
                'Aman',
                'Warning',
                'Kekurangan Stok'
            ],
            datasets: [
                {
                    data: <?= $statusData ?>,
                    backgroundColor : ['#00a65a', '#f39c12', '#f56954'],
                }
            ]
        }
        var kondisiOptions     = {
            maintainAspectRatio : false,
            responsive : true,
        }
        new Chart(kondisiChartCanvas, {
            type: 'doughnut',
            data: kondisiData,
            options: kondisiOptions
        })

        // Line Chart - Tren Pemakaian Produksi vs Pembelian
        var usageTrendChartCanvas = $('#usageTrendChart').get(0).getContext('2d')
        var usageTrendData = {
            labels  : <?= $trendLabels ?>,
            datasets: [
                {
                    label               : 'Tren Pembelian (Masuk)',
                    backgroundColor     : 'rgba(0,166,90,0.9)',
                    borderColor         : 'rgba(0,166,90,0.8)',
                    pointRadius         : true,
                    pointColor          : '#00a65a',
                    pointStrokeColor    : 'rgba(0,166,90,1)',
                    pointHighlightFill  : '#fff',
                    pointHighlightStroke: 'rgba(0,166,90,1)',
                    data                : <?= $trendMasuk ?>,
                    fill                : false
                },
                {
                    label               : 'Tren Pemakaian Produksi (Keluar)',
                    backgroundColor     : 'rgba(245,105,84,0.9)',
                    borderColor         : 'rgba(245,105,84,0.8)',
                    pointRadius         : true,
                    pointColor          : '#f56954',
                    pointStrokeColor    : 'rgba(245,105,84,1)',
                    pointHighlightFill  : '#fff',
                    pointHighlightStroke: 'rgba(245,105,84,1)',
                    data                : <?= $trendKeluar ?>,
                    fill                : false
                }
            ]
        }

        var usageTrendOptions = {
            maintainAspectRatio : false,
            responsive : true,
            datasetFill : false
        }

        new Chart(usageTrendChartCanvas, {
            type: 'line',
            data: usageTrendData,
            options: usageTrendOptions
        })
    })
</script>
<?= $this->endSection() ?>
