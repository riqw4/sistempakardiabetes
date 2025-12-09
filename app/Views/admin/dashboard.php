<?php 
$sidebarActive = 'dashboard'; 
?>
<?= $this->include('admin/templates/header') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
    </h1>
    <div>
        <a href="<?= base_url('/diagnosis') ?>" target="_blank" class="btn btn-primary shadow-sm mr-2">
            <i class="fas fa-rocket mr-2"></i>Test Diagnosis
        </a>
        <button onclick="refreshDashboard()" class="btn btn-success shadow-sm">
            <i class="fas fa-sync-alt mr-2"></i>Refresh
        </button>
    </div>
</div>

<!-- Key Metrics Row -->
<div class="row">
    <!-- Total Gejala -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            <i class="fas fa-list-alt mr-1"></i>Total Gejala
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalGejala"><?= $total_gejala ?></div>
                        <div class="mt-2 mb-0 text-muted text-xs">
                            <span class="text-success mr-2">
                                <i class="fas fa-arrow-up"></i> 100%
                            </span>
                            <span>Dari total data</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-list-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Penyakit -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            <i class="fas fa-disease mr-1"></i>Jenis Diabetes
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalPenyakit"><?= $total_penyakit ?>
                        </div>
                        <div class="mt-2 mb-0 text-muted text-xs">
                            <span>Tipe 1 & Tipe 2</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-disease fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Diagnosis -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            <i class="fas fa-stethoscope mr-1"></i>Total Diagnosis
                        </div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800" id="totalDiagnosis">
                                    <?= $total_diagnosis ?></div>
                            </div>
                            <div class="col">
                                <div class="progress progress-sm mr-2">
                                    <div class="progress-bar bg-info" role="progressbar"
                                        style="width: <?= min(($total_diagnosis / 100) * 100, 100) ?>%"
                                        aria-valuenow="<?= $total_diagnosis ?>" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-stethoscope fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Diagnosis Hari Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            <i class="fas fa-calendar-day mr-1"></i>Diagnosis Hari Ini
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="diagnosisHariIni">
                            <?= $total_diagnosis_hari_ini ?></div>
                        <div class="mt-2 mb-0 text-muted text-xs">
                            <span>Tanggal: <?= date('d/m/Y') ?></span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts & Statistics -->
<div class="row">
    <!-- Diagnosis Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line mr-2"></i>Statistik Diagnosis 7 Hari Terakhir
                </h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="diagnosisChart" width="100%" height="40"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Disease Distribution -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie mr-2"></i>Distribusi Penyakit
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="diseaseChart" width="100%" height="200"></canvas>
                </div>
                <div class="mt-4 text-center small">
                    <span class="mr-2">
                        <i class="fas fa-circle text-primary"></i> Diabetes Tipe 1
                    </span>
                    <span class="mr-2">
                        <i class="fas fa-circle text-success"></i> Diabetes Tipe 2
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Diagnosis Terbaru & Quick Actions -->
<div class="row">
    <!-- Diagnosis Terbaru -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history mr-2"></i>Diagnosis Terbaru
                </h6>
                <a href="<?= base_url('/admin/riwayat') ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-list mr-1"></i>Lihat Semua
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Kode</th>
                                <th>Pasien</th>
                                <th>Usia</th>
                                <th>Diagnosis</th>
                                <th>Akurasi</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($diagnosis_terbaru)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-file-medical fa-2x text-gray-300 mb-3"></i>
                                    <p class="text-muted">Belum ada data diagnosis</p>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($diagnosis_terbaru as $item): ?>
                            <tr>
                                <td>
                                    <span
                                        class="badge badge-primary font-weight-normal"><?= $item['kode_diagnosis'] ?? 'N/A' ?></span>
                                </td>
                                <td>
                                    <div class="font-weight-bold"><?= esc($item['nama_pasien']) ?></div>
                                    <small
                                        class="text-muted"><?= $item['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></small>
                                </td>
                                <td><?= $item['usia'] ?? 'N/A' ?> thn</td>
                                <td>
                                    <?php 
                                        $hasil = is_array($item['hasil_diagnosis']) ? $item['hasil_diagnosis'] : json_decode($item['hasil_diagnosis'], true);
                                        
                                        if ($hasil && isset($hasil['penyakit']['nama_penyakit'])) {
                                            $isTipe1 = ($hasil['diagnosed_disease'] ?? '') === 'P001';
                                            $badgeColor = $isTipe1 ? 'primary' : 'success';
                                            $icon = $isTipe1 ? 'fa-bolt' : 'fa-shield-alt';
                                            echo '<span class="badge badge-' . $badgeColor . '">';
                                            echo '<i class="fas ' . $icon . ' mr-1"></i>';
                                            echo esc($hasil['penyakit']['nama_penyakit']);
                                            echo '</span>';
                                        } else {
                                            echo '<span class="badge badge-secondary">Tidak diketahui</span>';
                                        }
                                    ?>
                                </td>
                                <td>
                                    <div class="progress mb-1" style="height: 6px;">
                                        <div class="progress-bar bg-info" role="progressbar"
                                            style="width: <?= $item['persentase'] ?? 0 ?>%"
                                            aria-valuenow="<?= $item['persentase'] ?? 0 ?>" aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-info font-weight-bold">
                                        <?= number_format($item['persentase'] ?? 0, 1) ?>%
                                    </small>
                                </td>
                                <td>
                                    <small><?= date('H:i', strtotime($item['created_at'])) ?></small><br>
                                    <small class="text-muted"><?= date('d/m', strtotime($item['created_at'])) ?></small>
                                </td>
                                <td>
                                    <a href="<?= base_url('/admin/riwayat/' . $item['id']) ?>"
                                        class="btn btn-info btn-sm" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & System Info -->
    <div class="col-lg-4 mb-4">
        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-rocket mr-2"></i>Quick Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <a href="<?= base_url('/admin/gejala') ?>" class="btn btn-primary btn-block btn-sm py-2">
                            <i class="fas fa-list-alt fa-lg mb-1"></i><br>Gejala
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="<?= base_url('/admin/penyakit') ?>" class="btn btn-success btn-block btn-sm py-2">
                            <i class="fas fa-disease fa-lg mb-1"></i><br>Penyakit
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="<?= base_url('/admin/basis-pengetahuan') ?>"
                            class="btn btn-info btn-block btn-sm py-2">
                            <i class="fas fa-brain fa-lg mb-1"></i><br>Basis Pengetahuan
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="<?= base_url('/admin/riwayat') ?>" class="btn btn-warning btn-block btn-sm py-2">
                            <i class="fas fa-history fa-lg mb-1"></i><br>Riwayat
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="<?= base_url('/admin/users') ?>" class="btn btn-secondary btn-block btn-sm py-2">
                            <i class="fas fa-users fa-lg mb-1"></i><br>Admin
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="<?= base_url('/diagnosis') ?>" target="_blank"
                            class="btn btn-danger btn-block btn-sm py-2">
                            <i class="fas fa-diagnoses fa-lg mb-1"></i><br>Test
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-info-circle mr-2"></i>System Info
                </h6>
            </div>
            <div class="card-body">
                <div class="system-info">
                    <div class="d-flex justify-content-between mb-2">
                        <span>PHP Version:</span>
                        <span class="font-weight-bold"><?= phpversion() ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>CodeIgniter:</span>
                        <span class="font-weight-bold">4.x</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Server Time:</span>
                        <span class="font-weight-bold"><?= date('H:i:s') ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Memory Usage:</span>
                        <span class="font-weight-bold"><?= round(memory_get_usage(true) / 1024 / 1024, 2) ?> MB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/templates/footer') ?>

<script>
// Chart.js for Dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Diagnosis Chart
    const diagnosisCtx = document.getElementById('diagnosisChart').getContext('2d');
    const diagnosisChart = new Chart(diagnosisCtx, {
        type: 'line',
        data: {
            labels: ['6 Hari Lalu', '5 Hari Lalu', '4 Hari Lalu', '3 Hari Lalu', '2 Hari Lalu',
                'Kemarin', 'Hari Ini'
            ],
            datasets: [{
                label: 'Jumlah Diagnosis',
                data: [12, 19, 15, 17, 14, 16, <?= $total_diagnosis_hari_ini ?>],
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 2,
                pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                tension: 0.4
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Disease Distribution Chart
    const diseaseCtx = document.getElementById('diseaseChart').getContext('2d');
    const diseaseChart = new Chart(diseaseCtx, {
        type: 'doughnut',
        data: {
            labels: ['Diabetes Tipe 1', 'Diabetes Tipe 2'],
            datasets: [{
                data: [35, 65], // Sample data - in real app, calculate from actual data
                backgroundColor: ['#4e73df', '#1cc88a'],
                hoverBackgroundColor: ['#2e59d9', '#17a673'],
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    display: false
                }
            }
        },
    });
});

// Refresh Dashboard Function
function refreshDashboard() {
    const refreshBtn = event.target;
    const originalHTML = refreshBtn.innerHTML;

    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
    refreshBtn.disabled = true;

    // Simulate refresh
    setTimeout(() => {
        // In real application, you would fetch updated data via AJAX
        document.getElementById('diagnosisHariIni').textContent = '<?= $total_diagnosis_hari_ini ?>';

        refreshBtn.innerHTML = originalHTML;
        refreshBtn.disabled = false;

        // Show success message
        showNotification('Dashboard berhasil di-refresh!', 'success');
    }, 1000);
}

// Notification function
function showNotification(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'warning': 'alert-warning',
        'info': 'alert-info'
    } [type] || 'alert-info';

    const notification = document.createElement('div');
    notification.className = `alert ${alertClass} alert-dismissible fade show`;
    notification.innerHTML = `
        ${message}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    `;

    document.querySelector('.main-content').insertBefore(notification, document.querySelector('.main-content')
        .firstChild);

    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Auto refresh every 30 seconds
setInterval(() => {
    // In real app, you might want to refresh specific components
    console.log('Auto-refresh dashboard data');
}, 30000);
</script>