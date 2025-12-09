<?= $this->include('templates/header') ?>

<!-- Hero Section -->
<section class="hero-section" id="home">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Deteksi Dini Diabetes Lebih Mudah</h1>
                <p class="lead mb-4">Sistem pakar diagnosis diabetes menggunakan algoritma Naive Bayes untuk memberikan
                    hasil diagnosis yang akurat dan terpercaya dalam hitungan detik.</p>

                <!-- Stats -->
                <div class="row mt-5">
                    <div class="col-4 text-center">
                        <div class="stat-number"><?= $total_gejala ?? '26' ?></div>
                        <div class="stat-label">Gejala</div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="stat-number"><?= $total_penyakit ?? '2' ?></div>
                        <div class="stat-label">Jenis Diabetes</div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="stat-number"><?= $total_diagnosis ?? '150+' ?></div>
                        <div class="stat-label">Diagnosis</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                        alt="Diabetes Diagnosis" class="img-fluid rounded shadow hero-img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features-section py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Mengapa Memilih Sistem Kami?</h2>
                <p class="lead text-muted">Teknologi canggih untuk diagnosis diabetes yang akurat dan cepat</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-brain fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Algoritma Naive Bayes</h4>
                        <p class="text-muted">Menggunakan machine learning canggih untuk analisis gejala dengan akurasi
                            tinggi berdasarkan data penelitian terbaru.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-bolt fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Diagnosis Cepat</h4>
                        <p class="text-muted">Proses diagnosis hanya dalam hitungan detik tanpa perlu registrasi atau
                            login yang rumit.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-user-md fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Hasil Terpercaya</h4>
                        <p class="text-muted">Berdasarkan penelitian medis dan konsultasi dengan pakar kesehatan
                            diabetes terpercaya.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shield-alt fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Privasi Terjaga</h4>
                        <p class="text-muted">Data pribadi Anda aman dan tidak dibagikan kepada pihak manapun tanpa
                            izin.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-clock fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">24/7 Tersedia</h4>
                        <p class="text-muted">Layanan diagnosis tersedia kapan saja, di mana saja tanpa batasan waktu.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-mobile-alt fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Responsif</h4>
                        <p class="text-muted">Dapat diakses dengan optimal dari berbagai perangkat termasuk smartphone
                            dan tablet.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gejala Section -->
<section id="gejala" class="gejala-section py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Gejala Diabetes yang Diperiksa</h2>
                <p class="lead text-muted">Sistem kami menganalisis berbagai gejala diabetes untuk diagnosis yang
                    komprehensif</p>
            </div>
        </div>

        <div class="row">
            <?php if (!empty($gejala)): ?>
            <?php foreach (array_slice($gejala, 0, 12) as $index => $item): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card h-100 border-0 shadow-sm gejala-card">
                    <div class="card-body text-center p-4">
                        <div class="gejala-icon mb-3">
                            <i class="fas fa-<?= getGejalaIconByKode($item['kode_gejala']) ?> fa-2x text-white"></i>
                        </div>
                        <h6 class="card-title fw-bold mb-2 text-primary"><?= esc($item['kode_gejala']) ?></h6>
                        <p class="card-text small text-muted"><?= esc($item['nama_gejala']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (count($gejala) > 12): ?>
            <div class="col-12 text-center mt-4">
                <a href="<?= base_url('gejala') ?>" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Lihat Semua Gejala
                </a>
            </div>
            <?php endif; ?>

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
    </div>
</section>

<!-- About Diabetes Section -->
<section id="about" class="about-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-5 fw-bold mb-4">Tentang Diabetes</h2>
                <p class="lead mb-4">Diabetes adalah penyakit kronis yang terjadi ketika pankreas tidak menghasilkan
                    cukup insulin, atau ketika tubuh tidak dapat secara efektif menggunakan insulin yang dihasilkan.</p>

                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-bolt text-primary me-3 fa-2x"></i>
                            <div>
                                <h5 class="fw-bold">Diabetes Tipe 1</h5>
                                <p class="text-muted mb-0">Tergantung insulin</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-shield-alt text-success me-3 fa-2x"></i>
                            <div>
                                <h5 class="fw-bold">Diabetes Tipe 2</h5>
                                <p class="text-muted mb-0">Tidak tergantung insulin</p>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="<?= base_url('diagnosis') ?>" class="btn btn-primary btn-lg mt-3">
                    <i class="fas fa-stethoscope me-2"></i>Diagnosis Sekarang
                </a>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <img src="<?= base_url('img/diabetes.jpg') ?>" alt="Diabetes Awareness"
                        class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->include('templates/footer') ?>