<?= $this->include('templates/header') ?>

<!-- Hasil Diagnosis -->
<section class="py-5" style="min-height: 80vh; margin-top: 76px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="fas fa-file-medical me-2"></i>Hasil Diagnosis</h4>
                    </div>
                    <div class="card-body">
                        <!-- Informasi Pasien -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Kode Diagnosis:</h6>
                                <p class="fw-bold text-primary"><?= $kode_diagnosis ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6>Nama Pasien:</h6>
                                <p class="fw-bold"><?= $nama_pasien ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6>Tanggal Diagnosis:</h6>
                                <p class="fw-bold"><?= date('d/m/Y H:i') ?></p>
                            </div>
                            <div class="col-md-6">
                                <h6>Status:</h6>
                                <span class="badge bg-success">Selesai</span>
                            </div>
                        </div>

                        <!-- Hasil Utama -->
                        <div class="alert alert-info">
                            <h5 class="alert-heading">Hasil Diagnosis:</h5>
                            <hr>
                            <h4 class="text-primary mb-2"><?= $hasil['penyakit']['nama_penyakit'] ?></h4>
                            <p class="mb-0">
                                <i class="fas fa-chart-line me-2"></i>
                                Tingkat Kemiripan:
                                <strong><?= number_format($hasil['max_probability'], 2) ?>%</strong>
                            </p>
                        </div>

                        <!-- Progress Bar Confidence -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tingkat Keyakinan Sistem:</span>
                                <span
                                    class="fw-bold text-primary"><?= number_format($hasil['max_probability'], 1) ?>%</span>
                            </div>
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-<?= $hasil['max_probability'] >= 80 ? 'success' : ($hasil['max_probability'] >= 60 ? 'warning' : 'info') ?>"
                                    role="progressbar" style="width: <?= $hasil['max_probability'] ?>%"
                                    aria-valuenow="<?= $hasil['max_probability'] ?>" aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>
                            </div>
                            <small class="text-muted">
                                <?php if ($hasil['max_probability'] >= 80): ?>
                                Tingkat keyakinan tinggi - sangat disarankan konsultasi dokter
                                <?php elseif ($hasil['max_probability'] >= 60): ?>
                                Tingkat keyakinan sedang - disarankan konsultasi dokter
                                <?php else: ?>
                                Tingkat keyakinan rendah - disarankan observasi lebih lanjut
                                <?php endif; ?>
                            </small>
                        </div>

                        <!-- Deskripsi Penyakit -->
                        <div class="mb-4">
                            <h5 class="d-flex align-items-center">
                                <i class="fas fa-info-circle text-primary me-2"></i>
                                Deskripsi Penyakit
                            </h5>
                            <div class="p-3 bg-light rounded">
                                <?= nl2br($hasil['penyakit']['deskripsi']) ?>
                            </div>
                        </div>

                        <!-- Solusi -->
                        <div class="mb-4">
                            <h5 class="d-flex align-items-center">
                                <i class="fas fa-hand-holding-medical text-success me-2"></i>
                                Rekomendasi Penanganan
                            </h5>
                            <div class="p-3 bg-light rounded">
                                <?= nl2br($hasil['penyakit']['solusi']) ?>
                            </div>
                        </div>

                        <!-- Probabilitas Detail dengan Chart -->
                        <?php if (isset($hasil['probabilities']) && is_array($hasil['probabilities'])): ?>
                        <div class="mb-4">
                            <h5 class="d-flex align-items-center">
                                <i class="fas fa-chart-bar text-info me-2"></i>
                                Detail Probabilitas
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="chart-container" style="height: 200px;">
                                        <canvas id="probabilityChart"></canvas>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <?php foreach ($hasil['probabilities'] as $penyakitKode => $probability): ?>
                                    <div
                                        class="d-flex justify-content-between align-items-center p-2 border rounded mb-2">
                                        <div class="d-flex align-items-center">
                                            <i
                                                class="fas fa-<?= getPenyakitIcon($penyakitKode) ?> text-<?= getPenyakitBadgeColor($penyakitKode) ?> me-2"></i>
                                            <span>
                                                <?php 
                                                    $penyakit = $hasil['penyakit'];
                                                    if ($penyakitKode === $hasil['diagnosed_disease']) {
                                                        echo '<strong>' . $penyakit['nama_penyakit'] . '</strong>';
                                                    } else {
                                                        echo 'Diabetes ' . ($penyakitKode === 'P001' ? 'Tipe 1' : 'Tipe 2');
                                                    }
                                                ?>
                                            </span>
                                        </div>
                                        <span class="fw-bold text-<?= getPenyakitBadgeColor($penyakitKode) ?>">
                                            <?= number_format($probability, 2) ?>%
                                        </span>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Gejala Terpilih -->
                        <div class="mb-4">
                            <h5 class="d-flex align-items-center">
                                <i class="fas fa-list-check text-warning me-2"></i>
                                Gejala yang Dipilih
                                <span class="badge bg-primary ms-2"><?= count($gejala_terpilih) ?> gejala</span>
                            </h5>
                            <div class="row">
                                <?php foreach ($gejala_terpilih as $index => $gejala): ?>
                                <div class="col-md-6 mb-2">
                                    <div class="d-flex align-items-center p-2 border rounded">
                                        <div class="gejala-icon-small me-3">
                                            <i class="fas fa-<?= getGejalaIcon($index) ?> text-white"></i>
                                        </div>
                                        <span><?= $gejala ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="text-center mt-4 pt-3 border-top">
                            <a href="<?= base_url('diagnosis') ?>" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-redo me-2"></i>Diagnosis Lagi
                            </a>
                            <a href="<?= base_url() ?>" class="btn btn-outline-secondary btn-lg me-3">
                                <i class="fas fa-home me-2"></i>Kembali ke Home
                            </a>
                            <a href="<?= base_url('gejala') ?>" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-list me-2"></i>Lihat Gejala
                            </a>

                            <!-- Print Button -->
                            <button onclick="printDiagnosis()" class="btn btn-outline-info btn-lg ms-3">
                                <i class="fas fa-print me-2"></i>Print Hasil
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Disclaimer -->
                <div class="alert alert-warning mt-4">
                    <div class="d-flex">
                        <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
                        <div>
                            <strong class="d-block mb-1">Disclaimer:</strong>
                            <small class="mb-0">
                                Hasil diagnosis ini merupakan perkiraan berdasarkan sistem pakar dan algoritma Naive
                                Bayes.
                                Hasil ini tidak menggantikan konsultasi dengan dokter profesional. Disarankan untuk
                                berkonsultasi
                                dengan dokter untuk diagnosis yang lebih akurat dan penanganan medis yang tepat.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Print Styles -->
<style>
@media print {

    /* Sembunyikan elemen yang tidak perlu */
    .navbar,
    .btn,
    .alert-warning,
    .search-box,
    .card-header,
    .progress,
    .chart-container,
    .gejala-icon-small,
    .badge {
        display: none !important;
    }

    /* Reset margin dan padding untuk print */
    body {
        margin: 0 !important;
        padding: 0 !important;
        font-size: 12pt;
        line-height: 1.4;
        color: #000 !important;
        background: #fff !important;
    }

    .container {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .card-body {
        padding: 0 !important;
    }

    /* Header khusus untuk print */
    .print-header {
        display: block !important;
        text-align: center;
        border-bottom: 2px solid #000;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .print-header h1 {
        font-size: 18pt;
        margin-bottom: 5px;
        color: #000;
    }

    .print-header .subtitle {
        font-size: 12pt;
        margin-bottom: 10px;
    }

    .print-header .clinic-info {
        font-size: 10pt;
        margin-bottom: 5px;
    }

    /* Styling untuk konten hasil diagnosis */
    .print-section {
        margin-bottom: 20px;
        page-break-inside: avoid;
    }

    .print-section-title {
        font-size: 14pt;
        font-weight: bold;
        border-bottom: 1px solid #000;
        padding-bottom: 5px;
        margin-bottom: 10px;
    }

    .print-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 15px;
    }

    .print-info-item {
        margin-bottom: 8px;
    }

    .print-info-label {
        font-weight: bold;
        margin-bottom: 2px;
    }

    .print-diagnosis-result {
        background-color: #f0f8ff;
        border: 1px solid #ccc;
        padding: 15px;
        margin-bottom: 15px;
        border-left: 4px solid #007bff;
    }

    .print-diagnosis-name {
        font-size: 16pt;
        font-weight: bold;
        color: #007bff;
        margin-bottom: 5px;
    }

    .print-confidence {
        font-weight: bold;
    }

    .print-description,
    .print-treatment {
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        padding: 12px;
        margin-bottom: 15px;
    }

    .print-symptoms-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .print-symptom-item {
        padding: 5px;
        border-bottom: 1px dotted #ccc;
    }

    .print-footer {
        margin-top: 30px;
        padding-top: 15px;
        border-top: 1px solid #000;
        font-size: 10pt;
        text-align: center;
    }

    .print-signature-area {
        margin-top: 40px;
        display: flex;
        justify-content: space-between;
    }

    .print-signature-box {
        width: 45%;
        text-align: center;
    }

    .print-signature-line {
        border-top: 1px solid #000;
        margin-top: 60px;
        width: 100%;
    }

    .print-disclaimer {
        font-size: 9pt;
        font-style: italic;
        margin-top: 20px;
        text-align: justify;
    }
}

/* Sembunyikan elemen print khusus saat tidak dalam mode print */
.print-only {
    display: none;
}
</style>

<!-- Template untuk print -->
<div id="print-template" class="print-only">
    <div class="print-header">
        <h1>HASIL DIAGNOSIS MEDIS</h1>
        <div class="subtitle">Sistem Pakar Diagnosis Diabetes</div>

    </div>

    <div class="print-section">
        <div class="print-section-title">INFORMASI PASIEN</div>
        <div class="print-info-grid">
            <div class="print-info-item">
                <div class="print-info-label">Kode Diagnosis</div>
                <div><?= $kode_diagnosis ?></div>
            </div>
            <div class="print-info-item">
                <div class="print-info-label">Nama Pasien</div>
                <div><?= $nama_pasien ?></div>
            </div>
            <div class="print-info-item">
                <div class="print-info-label">Tanggal Diagnosis</div>
                <div><?= date('d/m/Y H:i') ?></div>
            </div>
            <div class="print-info-item">
                <div class="print-info-label">Status</div>
                <div>Selesai</div>
            </div>
        </div>
    </div>

    <div class="print-section">
        <div class="print-section-title">HASIL DIAGNOSIS</div>
        <div class="print-diagnosis-result">
            <div class="print-diagnosis-name"><?= $hasil['penyakit']['nama_penyakit'] ?></div>
            <div class="print-confidence">Tingkat Kemiripan: <?= number_format($hasil['max_probability'], 2) ?>%</div>
            <div class="print-confidence-level">
                <?php if ($hasil['max_probability'] >= 80): ?>
                (Tingkat keyakinan tinggi - sangat disarankan konsultasi dokter)
                <?php elseif ($hasil['max_probability'] >= 60): ?>
                (Tingkat keyakinan sedang - disarankan konsultasi dokter)
                <?php else: ?>
                (Tingkat keyakinan rendah - disarankan observasi lebih lanjut)
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="print-section">
        <div class="print-section-title">DESKRIPSI PENYAKIT</div>
        <div class="print-description">
            <?= nl2br($hasil['penyakit']['deskripsi']) ?>
        </div>
    </div>

    <div class="print-section">
        <div class="print-section-title">REKOMENDASI PENANGANAN</div>
        <div class="print-treatment">
            <?= nl2br($hasil['penyakit']['solusi']) ?>
        </div>
    </div>

    <div class="print-section">
        <div class="print-section-title">GEJALA YANG DIPILIH</div>
        <div class="print-symptoms-grid">
            <?php foreach ($gejala_terpilih as $index => $gejala): ?>
            <div class="print-symptom-item"><?= $gejala ?></div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="print-footer">
        <div class="print-disclaimer">
            <strong>Disclaimer:</strong> Hasil diagnosis ini merupakan perkiraan berdasarkan sistem pakar dan algoritma
            Naive Bayes. Hasil ini tidak menggantikan konsultasi dengan dokter profesional. Disarankan untuk
            berkonsultasi dengan dokter untuk diagnosis yang lebih akurat dan penanganan medis yang tepat.
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Probability Chart
    <?php if (isset($hasil['probabilities']) && is_array($hasil['probabilities'])): ?>
    const ctx = document.getElementById('probabilityChart').getContext('2d');
    const probabilityChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [<?php 
                foreach ($hasil['probabilities'] as $penyakitKode => $probability) {
                    echo "'" . ($penyakitKode === 'P001' ? 'Diabetes Tipe 1' : 'Diabetes Tipe 2') . "',";
                }
            ?>],
            datasets: [{
                label: 'Probabilitas (%)',
                data: [<?php echo implode(',', $hasil['probabilities']); ?>],
                backgroundColor: [
                    'rgba(78, 115, 223, 0.8)',
                    'rgba(28, 200, 138, 0.8)'
                ],
                borderColor: [
                    'rgba(78, 115, 223, 1)',
                    'rgba(28, 200, 138, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
    <?php endif; ?>

    // Auto-scroll to results
    setTimeout(() => {
        document.querySelector('.alert-info').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }, 500);
});

// Fungsi untuk print hasil diagnosis
function printDiagnosis() {
    // Buat jendela baru untuk print
    const printWindow = window.open('', '_blank');

    // Konten HTML untuk print
    const printContent = document.getElementById('print-template').innerHTML;

    // CSS untuk styling print
    const printStyles = `
        <style>
            body {
                font-family: 'Times New Roman', serif;
                font-size: 12pt;
                line-height: 1.4;
                color: #000;
                margin: 1cm;
            }
            .print-header {
                text-align: center;
                border-bottom: 2px solid #000;
                padding-bottom: 15px;
                margin-bottom: 20px;
            }
            .print-header h1 {
                font-size: 18pt;
                margin-bottom: 5px;
                color: #000;
            }
            .print-header .subtitle {
                font-size: 12pt;
                margin-bottom: 10px;
            }
            .print-header .clinic-info {
                font-size: 10pt;
                margin-bottom: 5px;
            }
            .print-section {
                margin-bottom: 20px;
                page-break-inside: avoid;
            }
            .print-section-title {
                font-size: 14pt;
                font-weight: bold;
                border-bottom: 1px solid #000;
                padding-bottom: 5px;
                margin-bottom: 10px;
            }
            .print-info-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                margin-bottom: 15px;
            }
            .print-info-item {
                margin-bottom: 8px;
            }
            .print-info-label {
                font-weight: bold;
                margin-bottom: 2px;
            }
            .print-diagnosis-result {
                background-color: #f0f8ff;
                border: 1px solid #ccc;
                padding: 15px;
                margin-bottom: 15px;
                border-left: 4px solid #007bff;
            }
            .print-diagnosis-name {
                font-size: 16pt;
                font-weight: bold;
                color: #007bff;
                margin-bottom: 5px;
            }
            .print-confidence {
                font-weight: bold;
            }
            .print-description, .print-treatment {
                background-color: #f9f9f9;
                border: 1px solid #ddd;
                padding: 12px;
                margin-bottom: 15px;
            }
            .print-symptoms-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .print-symptom-item {
                padding: 5px;
                border-bottom: 1px dotted #ccc;
            }
            .print-footer {
                margin-top: 30px;
                padding-top: 15px;
                border-top: 1px solid #000;
                font-size: 10pt;
                text-align: center;
            }
            .print-signature-area {
                margin-top: 40px;
                display: flex;
                justify-content: space-between;
            }
            .print-signature-box {
                width: 45%;
                text-align: center;
            }
            .print-signature-line {
                border-top: 1px solid #000;
                margin-top: 60px;
                width: 100%;
            }
            .print-disclaimer {
                font-size: 9pt;
                font-style: italic;
                margin-top: 20px;
                text-align: justify;
            }
            @media print {
                body {
                    margin: 1cm;
                }
            }
        </style>
    `;

    // Tulis konten ke jendela print
    printWindow.document.write(`
        <html>
            <head>
                <title>Hasil Diagnosis - <?= $nama_pasien ?></title>
                ${printStyles}
            </head>
            <body>
                ${printContent}
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() {
                            window.close();
                        }, 500);
                    };
                <\/script>
            </body>
        </html>
    `);

    printWindow.document.close();
}
</script>

<?= $this->include('templates/footer') ?>