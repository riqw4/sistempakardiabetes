<?= $this->include('templates/header') ?>

<!-- 404 Error Section -->
<section class="py-5" style="min-height: 80vh; margin-top: 76px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="error-content">
                    <i class="fas fa-exclamation-triangle fa-5x text-warning mb-4"></i>
                    <h1 class="display-4 fw-bold text-gray-800">404</h1>
                    <h2 class="h3 mb-4">Halaman Tidak Ditemukan</h2>
                    <p class="lead text-muted mb-5">
                        Maaf, halaman yang Anda cari tidak ditemukan atau sedang dalam pengembangan.
                    </p>

                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="<?= base_url() ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-home me-2"></i>Kembali ke Home
                        </a>
                        <a href="<?= base_url('diagnosis') ?>" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-diagnoses me-2"></i>Diagnosis Sekarang
                        </a>
                        <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->include('templates/footer') ?>