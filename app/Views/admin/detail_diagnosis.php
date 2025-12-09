<?php 
$sidebarActive = 'riwayat'; 
?>
<?= $this->include('admin/templates/header') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Diagnosis</h1>
        <a href="<?= base_url('/admin/riwayat') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Hasil Diagnosis</h6>
                </div>
                <div class="card-body">
                    <?php
                    // Data sudah di-decode di controller
                    $hasil = $hasil ?? [];
                    $gejala_terpilih = $gejala_terpilih ?? [];
                    ?>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Kode Diagnosis:</h6>
                            <p class="fw-bold text-primary"><?= $diagnosis['kode_diagnosis'] ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Tanggal Diagnosis:</h6>
                            <p class="fw-bold"><?= date('d/m/Y H:i', strtotime($diagnosis['created_at'])) ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Nama Pasien:</h6>
                            <p class="fw-bold"><?= $diagnosis['nama_pasien'] ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Usia:</h6>
                            <p class="fw-bold"><?= $diagnosis['usia'] ?> tahun</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Jenis Kelamin:</h6>
                            <p class="fw-bold"><?= $diagnosis['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></p>
                        </div>
                    </div>

                    <?php if (isset($hasil['penyakit'])): ?>
                    <div class="alert alert-info">
                        <h5 class="alert-heading">Hasil Diagnosis:</h5>
                        <hr>
                        <h4 class="text-primary"><?= $hasil['penyakit']['nama_penyakit'] ?? 'Tidak diketahui' ?></h4>
                        <p class="mb-0">Tingkat Kemiripan:
                            <strong><?= number_format(($hasil['max_probability'] ?? $diagnosis['persentase'] / 100) * 100, 2) ?>%</strong>
                        </p>
                    </div>

                    <div class="mb-4">
                        <h5>Deskripsi Penyakit:</h5>
                        <p class="text-justify">
                            <?= nl2br($hasil['penyakit']['deskripsi'] ?? 'Deskripsi tidak tersedia') ?></p>
                    </div>

                    <div class="mb-4">
                        <h5>Rekomendasi Penanganan:</h5>
                        <div class="bg-light p-3 rounded">
                            <?= nl2br($hasil['penyakit']['solusi'] ?? 'Solusi tidak tersedia') ?>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <h5 class="alert-heading">Data Diagnosis Tidak Lengkap</h5>
                        <p>Data hasil diagnosis tidak dapat ditampilkan dengan lengkap.</p>
                    </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <h5>Gejala yang Dipilih:</h5>
                        <div class="row">
                            <?php if (!empty($gejala_terpilih)): ?>
                            <?php foreach ($gejala_terpilih as $index => $gejala): ?>
                            <div class="col-md-6 mb-2">
                                <div class="d-flex align-items-center">
                                    <i class="fas <?= getGejalaIcon($index) ?> text-primary me-2"></i>
                                    <span><?= $gejala ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <div class="col-12">
                                <p class="text-muted">Tidak ada gejala yang dipilih.</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="<?= base_url('/admin/riwayat') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat
                        </a>
                        <a href="<?= base_url('/admin/riwayat/hapus/'.$diagnosis['id']) ?>" class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menghapus data diagnosis ini?')">
                            <i class="fas fa-trash me-2"></i>Hapus
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik Diagnosis</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="display-4 text-primary font-weight-bold">
                            <?= number_format(($hasil['max_probability'] ?? $diagnosis['persentase'] / 100) * 100, 1) ?>%
                        </div>
                        <div class="text-muted">Tingkat Keyakinan</div>
                    </div>

                    <div class="alert alert-warning small">
                        <strong>Catatan:</strong><br>
                        Diagnosis ini menggunakan algoritma Naive Bayes untuk menghitung probabilitas berdasarkan gejala
                        yang dipilih.
                    </div>

                    <?php if (isset($hasil['formatted_probabilities']) && !empty($hasil['formatted_probabilities'])): ?>
                    <div class="mt-3">
                        <h6>Detail Probabilitas:</h6>
                        <?php foreach ($hasil['formatted_probabilities'] as $prob): ?>
                        <div class="d-flex justify-content-between mb-2 p-2 border rounded">
                            <div>
                                <i class="fas <?= getPenyakitIcon($prob['kode']) ?> text-primary me-2"></i>
                                <span><?= $prob['penyakit'] ?></span>
                            </div>
                            <span class="fw-bold text-primary"><?= number_format($prob['probability'], 2) ?>%</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php elseif (isset($hasil['probabilities']) && is_array($hasil['probabilities'])): ?>
                    <div class="mt-3">
                        <h6>Detail Probabilitas:</h6>
                        <?php foreach ($hasil['probabilities'] as $penyakitKode => $probability): ?>
                        <div class="d-flex justify-content-between mb-2 p-2 border rounded">
                            <div>
                                <i class="fas <?= getPenyakitIcon($penyakitKode) ?> text-primary me-2"></i>
                                <span><?= $penyakitKode ?></span>
                            </div>
                            <span class="fw-bold text-primary"><?= number_format($probability, 2) ?>%</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info small">
                        <i class="fas fa-info-circle me-2"></i>
                        Data probabilitas tidak tersedia.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/templates/footer') ?>