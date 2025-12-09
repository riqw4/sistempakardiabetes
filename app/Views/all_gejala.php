<?= $this->include('templates/header') ?>

<!-- All Gejala Section -->
<section class="py-5" style="min-height: 80vh; background: #f8fafc; margin-top: 76px;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h1 class="display-5 fw-bold mb-3">Semua Gejala Diabetes</h1>
                <p class="lead text-muted">Berikut adalah daftar lengkap gejala diabetes yang dianalisis oleh sistem
                    kami</p>
                <div class="d-flex justify-content-center gap-3 mt-4">
                    <span class="badge bg-primary fs-6">Total: <?= $total_gejala ?> Gejala</span>
                </div>
            </div>
        </div>

        <div class="row">
            <?php if (!empty($gejala)): ?>
            <?php foreach ($gejala as $index => $item): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm gejala-card">
                    <div class="card-body text-center p-4">
                        <div class="gejala-icon mb-3">
                            <i class="fas fa-<?= getGejalaIconByKode($item['kode_gejala']) ?> fa-2x text-white"></i>
                        </div>
                        <h6 class="card-title fw-bold mb-2 text-primary"><?= esc($item['kode_gejala']) ?></h6>
                        <p class="card-text"><?= esc($item['nama_gejala']) ?></p>
                        <?php if (!empty($item['deskripsi'])): ?>
                        <small class="text-muted"><?= esc($item['deskripsi']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="py-4">
                    <i class="fas fa-list-alt fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Data gejala belum tersedia</h4>
                    <p class="text-muted">Silakan hubungi administrator untuk informasi lebih lanjut</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="<?= base_url() ?>" class="btn btn-outline-primary btn-lg me-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Home
                </a>
                <a href="<?= base_url('diagnosis') ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-diagnoses me-2"></i>Mulai Diagnosis
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->include('templates/footer') ?>