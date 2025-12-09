<!-- Footer -->
<footer class="bg-dark text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row">
            <!-- About Section -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="fw-bold mb-3 text-primary">
                    <i class="fas fa-stethoscope me-2"></i>Sistem Pakar Diabetes
                </h5>
                <p class="text-light opacity-75 mb-3">
                    Sistem pakar diagnosis diabetes menggunakan algoritma Naive Bayes untuk deteksi
                    dini yang akurat dan terpercaya.
                </p>
                <div class="social-links">
                    <a href="#" class="text-light me-3 opacity-75 hover-opacity-100" title="Facebook">
                        <i class="fab fa-facebook fa-lg"></i>
                    </a>
                    <a href="#" class="text-light me-3 opacity-75 hover-opacity-100" title="Twitter">
                        <i class="fab fa-twitter fa-lg"></i>
                    </a>
                    <a href="#" class="text-light me-3 opacity-75 hover-opacity-100" title="Instagram">
                        <i class="fab fa-instagram fa-lg"></i>
                    </a>
                    <a href="#" class="text-light opacity-75 hover-opacity-100" title="LinkedIn">
                        <i class="fab fa-linkedin fa-lg"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold mb-3 text-warning">Menu Cepat</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="<?= base_url() ?>#home"
                            class="text-light text-decoration-none opacity-75 hover-opacity-100 d-flex align-items-center">
                            <i class="fas fa-home me-2 fa-sm"></i>Home
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= base_url() ?>#features"
                            class="text-light text-decoration-none opacity-75 hover-opacity-100 d-flex align-items-center">
                            <i class="fas fa-star me-2 fa-sm"></i>Fitur
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= base_url() ?>#gejala"
                            class="text-light text-decoration-none opacity-75 hover-opacity-100 d-flex align-items-center">
                            <i class="fas fa-list me-2 fa-sm"></i>Gejala
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= base_url() ?>#about"
                            class="text-light text-decoration-none opacity-75 hover-opacity-100 d-flex align-items-center">
                            <i class="fas fa-info-circle me-2 fa-sm"></i>Tentang
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold mb-3 text-success">Layanan</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="<?= base_url('diagnosis') ?>"
                            class="text-light text-decoration-none opacity-75 hover-opacity-100 d-flex align-items-center">
                            <i class="fas fa-diagnoses me-2 fa-sm"></i>Diagnosis Online
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= base_url('gejala') ?>"
                            class="text-light text-decoration-none opacity-75 hover-opacity-100 d-flex align-items-center">
                            <i class="fas fa-clipboard-list me-2 fa-sm"></i>Daftar Gejala
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#"
                            class="text-light text-decoration-none opacity-75 hover-opacity-100 d-flex align-items-center">
                            <i class="fas fa-newspaper me-2 fa-sm"></i>Artikel Kesehatan
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#"
                            class="text-light text-decoration-none opacity-75 hover-opacity-100 d-flex align-items-center">
                            <i class="fas fa-shield-alt me-2 fa-sm"></i>Tips Pencegahan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h6 class="fw-bold mb-3 text-info">Kontak</h6>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="fas fa-map-marker-alt me-2 mt-1 text-primary"></i>
                        <span class="opacity-75">Jl. Kesehatan No. 123, Jakarta Pusat 10110</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fas fa-phone me-2 text-success"></i>
                        <span class="opacity-75">+62 812-3456-7890</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <i class="fas fa-envelope me-2 text-warning"></i>
                        <span class="opacity-75">info@sistempakardiabetes.com</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="fas fa-clock me-2 text-info"></i>
                        <span class="opacity-75">24/7 Online Support</span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="bg-secondary my-4">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                <p class="mb-0 opacity-75">
                    &copy; <?= date('Y') ?> Sistem Pakar Diabetes. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="<?= base_url('/admin/login') ?>"
                    class="text-light text-decoration-none opacity-75 hover-opacity-100 me-3 d-inline-flex align-items-center">
                    <i class="fas fa-cog me-1 fa-sm"></i>Admin Panel
                </a>
                <a href="#"
                    class="text-light text-decoration-none opacity-75 hover-opacity-100 me-3 d-inline-flex align-items-center">
                    <i class="fas fa-shield-alt me-1 fa-sm"></i>Privacy Policy
                </a>
                <a href="#"
                    class="text-light text-decoration-none opacity-75 hover-opacity-100 d-inline-flex align-items-center">
                    <i class="fas fa-file-contract me-1 fa-sm"></i>Terms of Service
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button class="btn btn-primary btn-floating rounded-circle position-fixed" id="backToTop"
    style="bottom: 20px; right: 20px; display: none; z-index: 1000;">
    <i class="fas fa-arrow-up"></i>
</button>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Back to top functionality
document.addEventListener('DOMContentLoaded', function() {
    const backToTopButton = document.getElementById('backToTop');

    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.style.display = 'block';
        } else {
            backToTopButton.style.display = 'none';
        }
    });

    backToTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});

// Hover effects for footer links
document.querySelectorAll('footer a').forEach(link => {
    link.addEventListener('mouseenter', function() {
        this.style.transition = 'all 0.3s ease';
    });
});
</script>

<style>
/* Footer Styles */
footer {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%) !important;
}

.hover-opacity-100:hover {
    opacity: 1 !important;
    transform: translateX(5px);
    transition: all 0.3s ease;
}

.social-links a:hover {
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

/* Back to top button styles */
.btn-floating {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}

.btn-floating:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.4);
}

/* Smooth transitions */
footer a,
.social-links a,
.btn-floating {
    transition: all 0.3s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {

    footer .col-lg-4,
    footer .col-lg-2,
    footer .col-lg-3 {
        margin-bottom: 2rem;
    }

    .btn-floating {
        width: 45px;
        height: 45px;
        bottom: 15px;
        right: 15px;
    }
}
</style>