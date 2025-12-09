<?= $this->include('templates/header') ?>

<!-- About Section -->
<section class="py-5" style="min-height: 80vh; margin-top: 76px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h1 class="display-4 fw-bold mb-4">Tentang Sistem Pakar Diabetes</h1>
                    <p class="lead text-muted">Sistem cerdas untuk diagnosis dini diabetes menggunakan teknologi terkini
                    </p>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-body p-4">
                                <h3 class="card-title fw-bold mb-3">Apa Itu Sistem Pakar?</h3>
                                <p class="card-text">Sistem pakar adalah program komputer yang menggunakan pengetahuan
                                    dan prosedur inferensi untuk memecahkan masalah yang biasanya memerlukan keahlian
                                    manusia.</p>
                                <p class="card-text">Sistem kami dirancang khusus untuk membantu diagnosis diabetes
                                    dengan akurasi tinggi menggunakan algoritma Naive Bayes.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow h-100">
                            <div class="card-body p-4">
                                <h3 class="card-title fw-bold mb-3">Teknologi yang Digunakan</h3>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>CodeIgniter 4
                                        Framework</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Algoritma Naive Bayes
                                    </li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Bootstrap 5</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>MySQL Database</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Responsive Design
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow mt-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3">Disclaimer Medis</h3>
                        <div class="alert alert-warning">
                            <p class="mb-0">
                                <strong>Perhatian:</strong> Hasil diagnosis dari sistem ini merupakan perkiraan
                                berdasarkan algoritma dan tidak menggantikan konsultasi dengan dokter profesional.
                                Selalu konsultasikan dengan tenaga medis untuk diagnosis dan penanganan yang tepat.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->include('templates/footer') ?>