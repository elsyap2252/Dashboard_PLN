<!DOCTYPE html>
<html lang="en">
<?php session_start() ?>
<?php

/* Data Kartu Metrik 8 */
$data_kontrak_aktif = 2912;
$data_gangguan_aktif = 182;
$data_total_anggaran_juta = 125.6; // dalam Juta
$data_realisasi_anggaran_persen = 86.4;

// Data Tabel Kontrak Aktif
$data_tabel_kontrak = [
    ['no' => 1, 'vendor' => 'PT Cahaya Utara', 'nilai' => 'Rp800 juta', 'tanggal' => '31 Oktober 2025', 'status' => 'success'],
    ['no' => 2, 'vendor' => 'CV Energi Mandiri', 'nilai' => 'Rp620 juta', 'tanggal' => '10 November 2025', 'status' => 'warning'],
    ['no' => 3, 'vendor' => 'PT Sinar Timur', 'nilai' => 'Rp713 juta', 'tanggal' => '12 November 2025', 'status' => 'success'],
    ['no' => 4, 'vendor' => 'CV Listrik Nusantara', 'nilai' => 'Rp670 juta', 'tanggal' => '12 November 2025', 'status' => 'danger'],
    ['no' => 5, 'vendor' => 'CV Cahaya Nusantara', 'nilai' => 'Rp803 juta', 'tanggal' => '20 November 2025', 'status' => 'success'],
    ['no' => 6, 'vendor' => 'PT Sinergi Timur', 'nilai' => 'Rp780 juta', 'tanggal' => '20 November 2025', 'status' => 'success'],
];

// Data Grafik (Dibutuhkan untuk Chart.js)
$data_p2tl_chart = [
    'Sudah Ditindaklanjuti' => 70,
    'Belum Ditindaklanjuti' => 30,
];

$data_anggaran_chart = [
    'AQ' => 60,
    'AKD' => 40,
];

// Data Grafik Distribusi Gangguan (Contoh: 12 bulan)
$data_gangguan_bulanan = [30, 60, 45, 80, 55, 90, 70, 50, 65, 85, 50, 75]; // Biru
$data_gangguan_bulanan_2 = [40, 50, 75, 40, 60, 80, 65, 45, 70, 90, 45, 60]; // Merah

$label_bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Dec'];


// =======================================================
// 🏷️ JUDUL HALAMAN (Sesuaikan dengan file index.php Anda)
// =======================================================
// Asumsikan AdminLTE menggunakan jQuery untuk mengubah judul.
// Jika Anda ingin mengubah judul, Anda dapat memasukkan tag <script> di sini.

// echo "<script>$('.m-0').text('Dashboard Utama')</script>";
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 mb-4">
            <h2 class="font-weight-bold">Dashboard Utama</h2>
        </div>
    </div>

    <div class="row">
        <?php 
        $metric_cards = [
            ['title' => 'Kontrak Aktif', 'value' => number_format($data_kontrak_aktif), 'icon' => 'fas fa-file-contract', 'change' => '18.1%', 'trend' => 'up', 'color' => 'info'],
            ['title' => 'Gangguan Aktif', 'value' => number_format($data_gangguan_aktif), 'icon' => 'fas fa-exclamation-triangle', 'change' => '9.8%', 'trend' => 'down', 'color' => 'warning'],
            ['title' => 'Total Anggaran', 'value' => 'Rp ' . number_format($data_total_anggaran_juta, 1) . ' juta', 'icon' => 'fas fa-money-bill-wave', 'change' => '10.3%', 'trend' => 'down', 'color' => 'success'],
            ['title' => 'Realisasi Anggaran', 'value' => number_format($data_realisasi_anggaran_persen, 1) . '%', 'icon' => 'fas fa-chart-line', 'change' => '43.8%', 'trend' => 'up', 'color' => 'primary'],
        ];
        
        foreach ($metric_cards as $card): 
        $trend_color = ($card['trend'] == 'up') ? 'text-success' : 'text-danger';
        $trend_icon = ($card['trend'] == 'up') ? 'fas fa-arrow-up' : 'fas fa-arrow-down';
        ?>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-white text-<?php echo $card['color']; ?>"><i class="<?php echo $card['icon']; ?>"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted"><?php echo $card['title']; ?></span>
                    <span class="info-box-number text-dark font-weight-bold"><?php echo $card['value']; ?></span>
                    <span class="<?php echo $trend_color; ?> text-sm">
                        <i class="<?php echo $trend_icon; ?>"></i> <?php echo $card['change']; ?>
                        <small class="text-muted ml-1">dari bulan lalu</small>
                    </span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row">
        
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm">
                <div class="card-header border-0">
                    <h3 class="card-title">Status Penetapan P2TL</h3>
                    <div class="card-tools">
                        <small class="text-muted">Distribusi total bulan ini (m)</small>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="p2tlChart" style="height:250px"></canvas>
                    <div class="mt-2">
                         <span class="badge" style="background-color:#FEEA00; color:#444;">Sudah Ditindaklanjuti</span>
                         <span class="badge" style="background-color:#EAEAEA; color:#444;">Belum Ditindaklanjuti</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card shadow-sm">
                <div class="card-header border-0">
                    <h3 class="card-title">Proporsi Anggaran</h3>
                    <div class="card-tools">
                        <small class="text-muted">Periode Oktober 2025</small>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="anggaranChart" style="height:250px"></canvas>
                    <div class="mt-2">
                        <span class="badge bg-primary">AQ</span>
                        <span class="badge bg-info">AKD</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 d-none d-lg-block">
            </div>

    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header border-0">
                    <h3 class="card-title">Kontrak Aktif</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Vendor</th>
                                <th>Nilai Kontrak</th>
                                <th>Tanggal Berakhir</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data_tabel_kontrak as $kontrak): ?>
                            <tr>
                                <td><?php echo $kontrak['no']; ?></td>
                                <td><?php echo $kontrak['vendor']; ?></td>
                                <td><?php echo $kontrak['nilai']; ?></td>
                                <td><?php echo $kontrak['tanggal']; ?></td>
                                <td><span class="badge badge-dot bg-<?php echo $kontrak['status']; ?>"></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header border-0">
                    <h3 class="card-title">Distribusi Gangguan</h3>
                </div>
                <div class="card-body">
                    <canvas id="gangguanChart" style="height:250px"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>

<script>
    $(function () {
        'use strict'

        // --- Data PHP ke JS ---
        const p2tlData = <?php echo json_encode(array_values($data_p2tl_chart)); ?>;
        const p2tlLabels = <?php echo json_encode(array_keys($data_p2tl_chart)); ?>;
        const anggaranData = <?php echo json_encode(array_values($data_anggaran_chart)); ?>;
        const anggaranLabels = <?php echo json_encode(array_keys($data_anggaran_chart)); ?>;
        const gangguanBulanan1 = <?php echo json_encode($data_gangguan_bulanan); ?>;
        const gangguanBulanan2 = <?php echo json_encode($data_gangguan_bulanan_2); ?>;
        const bulanLabels = <?php echo json_encode($label_bulan); ?>;


        // 1. Chart P2TL (Donut Kuning-Abu)
        var p2tlChartCanvas = $('#p2tlChart').get(0).getContext('2d')
        new Chart(p2tlChartCanvas, {
            type: 'doughnut',
            data: {
                labels: p2tlLabels,
                datasets: [{
                    data: p2tlData,
                    backgroundColor: ['#FEEA00', '#EAEAEA'], // Kuning dan Abu-abu
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                legend: { display: false }
            }
        })

        // 2. Chart Anggaran (Donut Biru-Biru Muda)
        var anggaranChartCanvas = $('#anggaranChart').get(0).getContext('2d')
        new Chart(anggaranChartCanvas, {
            type: 'doughnut',
            data: {
                labels: anggaranLabels,
                datasets: [{
                    data: anggaranData,
                    backgroundColor: ['#007bff', '#17a2b8'], // Primary dan Info
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                legend: { display: false }
            }
        })
        
        // 3. Chart Gangguan (Line Chart)
        var gangguanChartCanvas = $('#gangguanChart').get(0).getContext('2d');
        new Chart(gangguanChartCanvas, {
            type: 'line',
            data: {
                labels: bulanLabels,
                datasets: [{
                    label: 'Gangguan (Satu)',
                    data: gangguanBulanan1,
                    backgroundColor: 'rgba(0, 123, 255, 0)', // Transparan
                    borderColor: 'rgba(0, 123, 255, 1)', // Biru
                    pointBackgroundColor: 'rgba(0, 123, 255, 1)',
                    pointBorderColor: '#fff'
                },
                {
                    label: 'Gangguan (Dua)',
                    data: gangguanBulanan2,
                    backgroundColor: 'rgba(220, 53, 69, 0)', // Transparan
                    borderColor: 'rgba(220, 53, 69, 1)', // Merah
                    pointBackgroundColor: 'rgba(220, 53, 69, 1)',
                    pointBorderColor: '#fff'
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                legend: { display: false },
                scales: {
                    yAxes: [{
                        ticks: { beginAtZero: true },
                        scaleLabel: { display: true, labelString: 'Gangguan' }
                    }]
                }
            }
        });
    })
</script>