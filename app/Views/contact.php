<?= $this->include('templates/header') ?>

<!-- Contact Section -->
<section class="py-5" style="min-height: 80vh; margin-top: 76px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h1 class="display-4 fw-bold mb-4">Hubungi Kami</h1>
                    <p class="lead text-muted">Butuh bantuan atau memiliki pertanyaan? Silakan hubungi tim kami</p>
                </div>

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card shadow">
                            <div class="card-body p-4">
                                <h3 class="card-title fw-bold mb-4">Kirim Pesan</h3>

                                <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <?= session()->getFlashdata('success') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                <?php endif; ?>

                                <form method="post" action="<?= base_url('contact/send') ?>">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label">Nama Lengkap *</label>
                                            <input type="text" class="form-control" id="name" name="name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">Email *</label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Subjek</label>
                                        <input type="text" class="form-control" id="subject" name="subject">
                                    </div>
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Pesan *</label>
                                        <textarea class="form-control" id="message" name="message" rows="5"
                                            required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow">
                            <div class="card-body p-4">
                                <h3 class="card-title fw-bold mb-4">Informasi Kontak</h3>

                                <div class="mb-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-map-marker-alt text-primary me-3 fa-lg"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Alamat</h6>
                                            <p class="text-muted mb-0">Jl. Contoh No. 123<br>Jakarta, Indonesia</p>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-phone text-primary me-3 fa-lg"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Telepon</h6>
                                            <p class="text-muted mb-0">+62 812-3456-7890</p>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-envelope text-primary me-3 fa-lg"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Email</h6>
                                            <p class="text-muted mb-0">info@sistempakardiabetes.com</p>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock text-primary me-3 fa-lg"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Jam Operasional</h6>
                                            <p class="text-muted mb-0">Senin - Minggu<br>24/7 Online Support</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->include('templates/footer') ?>