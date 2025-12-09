<?= $this->include('templates/header') ?>

<!-- Diagnosis Form -->
<section class="py-4" style="min-height: 80vh; margin-top: 76px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xxl-10">
                <div class="card shadow-sm border-0 overflow-hidden">
                    <!-- Header Card -->
                    <div class="card-header bg-gradient-primary text-white py-4 px-4 px-md-5">
                        <div class="d-flex align-items-center">
                            <div class="header-icon me-3">
                                <i class="fas fa-diagnoses fa-2x"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h4 class="mb-1 fw-bold">Form Diagnosis Diabetes</h4>
                                <p class="mb-0 opacity-85 small">Isi data dengan lengkap untuk hasil diagnosis yang
                                    akurat</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <!-- Progress Indicator -->
                        <div class="progress-container mb-5">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small class="text-muted fw-medium">Langkah 1 dari 2</small>
                                <small class="text-primary fw-bold">66% selesai</small>
                            </div>
                            <div class="progress" style="height: 10px; border-radius: 10px;">
                                <div class="progress-bar bg-gradient-primary progress-bar-striped progress-bar-animated"
                                    role="progressbar" style="width: 66%" aria-valuenow="66" aria-valuemin="0"
                                    aria-valuemax="100"></div>
                            </div>
                        </div>

                        <!-- Alert Messages -->
                        <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4"
                            role="alert">
                            <i class="fas fa-exclamation-circle me-2 fa-lg flex-shrink-0"></i>
                            <div class="flex-grow-1 me-3"><?= session()->getFlashdata('error') ?></div>
                            <button type="button" class="btn-close flex-shrink-0" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4"
                            role="alert">
                            <i class="fas fa-check-circle me-2 fa-lg flex-shrink-0"></i>
                            <div class="flex-grow-1 me-3"><?= session()->getFlashdata('success') ?></div>
                            <button type="button" class="btn-close flex-shrink-0" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <form method="post" action="<?= base_url('diagnosis/proses') ?>" id="diagnosisForm">
                            <!-- Data Pasien Section -->
                            <div class="section-card mb-5">
                                <div class="section-header mb-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="section-icon me-2">
                                            <i class="fas fa-user-circle text-primary"></i>
                                        </div>
                                        <h5 class="section-title mb-0 fw-semibold">Data Pasien</h5>
                                    </div>
                                    <p class="text-muted mb-0 small">Isi data diri dengan benar dan lengkap</p>
                                </div>

                                <div class="row g-3">
                                    <!-- Nama Pasien -->
                                    <div class="col-md-6">
                                        <label for="nama_pasien" class="form-label fw-medium">Nama Pasien <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-user text-primary"></i>
                                            </span>
                                            <input type="text" class="form-control border-start-0" id="nama_pasien"
                                                name="nama_pasien" placeholder="Masukkan nama lengkap" required
                                                value="<?= old('nama_pasien') ?>">
                                        </div>
                                    </div>

                                    <!-- Usia -->
                                    <div class="col-md-3">
                                        <label for="usia" class="form-label fw-medium">Usia <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-birthday-cake text-primary"></i>
                                            </span>
                                            <input type="number" class="form-control border-start-0" id="usia"
                                                name="usia" min="1" max="120" placeholder="35" required
                                                value="<?= old('usia') ?>">
                                            <span class="input-group-text bg-light border-start-0">tahun</span>
                                        </div>
                                    </div>

                                    <!-- Jenis Kelamin -->
                                    <div class="col-md-3">
                                        <label for="jenis_kelamin" class="form-label fw-medium">Jenis Kelamin <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-venus-mars text-primary"></i>
                                            </span>
                                            <select class="form-select border-start-0" id="jenis_kelamin"
                                                name="jenis_kelamin" required>
                                                <option value="">Pilih</option>
                                                <option value="L" <?= old('jenis_kelamin') == 'L' ? 'selected' : '' ?>>
                                                    Laki-laki</option>
                                                <option value="P" <?= old('jenis_kelamin') == 'P' ? 'selected' : '' ?>>
                                                    Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Gejala Section -->
                            <div class="section-card">
                                <div class="section-header mb-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="section-icon me-2">
                                            <i class="fas fa-stethoscope text-primary"></i>
                                        </div>
                                        <h5 class="section-title mb-0 fw-semibold">Pilih Gejala yang Dialami</h5>
                                    </div>
                                    <div
                                        class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                                        <p class="text-muted mb-0 small">Pilih minimal satu gejala untuk memulai
                                            diagnosis</p>
                                        <div class="selected-counter">
                                            <span class="badge bg-primary rounded-pill px-3 py-2 fw-normal">
                                                <i class="fas fa-check-circle me-1"></i>
                                                <span id="selectedCount">0</span> gejala dipilih
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Controls - Select All & Search -->
                                <div class="controls-card mb-4">
                                    <div
                                        class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 p-3 bg-light rounded">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="selectAll">
                                            <label class="form-check-label fw-medium" for="selectAll">
                                                Pilih Semua Gejala
                                            </label>
                                        </div>
                                        <div class="search-box flex-grow-1 flex-md-grow-0" style="min-width: 250px;">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="fas fa-search text-muted"></i>
                                                </span>
                                                <input type="text" class="form-control border-start-0"
                                                    placeholder="Cari gejala..." id="filterGejala">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gejala List -->
                                <div class="gejala-list">
                                    <div class="row g-3" id="gejalaContainer">
                                        <?php foreach ($gejala as $index => $item): ?>
                                        <div class="col-xl-6 mb-3 gejala-item">
                                            <div class="gejala-card position-relative h-100">
                                                <input class="form-check-input gejala-checkbox" type="checkbox"
                                                    name="gejala[]" value="<?= $item['kode_gejala'] ?>"
                                                    id="gejala_<?= $item['id'] ?>"
                                                    data-nama="<?= esc($item['nama_gejala']) ?>">
                                                <label class="gejala-card-label w-100 h-100 cursor-pointer m-0"
                                                    for="gejala_<?= $item['id'] ?>">
                                                    <div class="gejala-card-content p-3 h-100">
                                                        <div class="d-flex align-items-start">
                                                            <div class="gejala-icon me-3 flex-shrink-0">
                                                                <i
                                                                    class="fas fa-<?= getGejalaIconByKode($item['kode_gejala']) ?> text-white"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-start mb-2">
                                                                    <strong
                                                                        class="text-primary d-block"><?= $item['kode_gejala'] ?></strong>
                                                                    <div class="form-check-indicator">
                                                                        <i class="fas fa-check-circle text-success"></i>
                                                                    </div>
                                                                </div>
                                                                <div class="gejala-nama fw-medium mb-2">
                                                                    <?= $item['nama_gejala'] ?></div>
                                                                <?php if (!empty($item['deskripsi'])): ?>
                                                                <small
                                                                    class="text-muted gejala-deskripsi d-block"><?= $item['deskripsi'] ?></small>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- No Results Message -->
                                    <div id="noResults" class="text-center py-5" style="display: none;">
                                        <div class="no-results-icon mb-3">
                                            <i class="fas fa-search fa-3x text-muted opacity-50"></i>
                                        </div>
                                        <h5 class="text-muted mb-2">Tidak ada gejala ditemukan</h5>
                                        <p class="text-muted small">Coba dengan kata kunci lain</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="action-section mt-5 pt-4 border-top">
                                <div
                                    class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                                    <div class="order-2 order-md-1">
                                        <a href="<?= base_url() ?>" class="btn btn-outline-secondary btn-lg px-4">
                                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Home
                                        </a>
                                    </div>
                                    <div
                                        class="order-1 order-md-2 d-flex flex-column flex-md-row align-items-center gap-3">
                                        <!-- Loading State -->
                                        <div id="loadingState" class="d-none">
                                            <div class="d-flex align-items-center text-primary">
                                                <div class="spinner-border spinner-border-sm me-2" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                                <span class="small">Memproses diagnosis...</span>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-lg px-4 py-2 fw-semibold"
                                            id="submitBtn">
                                            <i class="fas fa-calculator me-2"></i>Proses Diagnosis
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Information Card -->
                <div class="info-card mt-4">
                    <div class="card shadow-sm border-0 bg-light">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 mt-1">
                                    <i class="fas fa-info-circle text-primary fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-semibold mb-2">Informasi Diagnosis</h6>
                                    <p class="small text-muted mb-0">
                                        Sistem menggunakan algoritma Naive Bayes untuk menganalisis gejala yang dipilih.
                                        Hasil diagnosis merupakan perkiraan berdasarkan data training dan tidak
                                        menggantikan
                                        konsultasi dokter. Untuk diagnosis yang akurat, disarankan untuk berkonsultasi
                                        langsung
                                        dengan tenaga medis profesional.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Custom Variables */
:root {
    --primary-color: #4e73df;
    --primary-dark: #224abe;
    --secondary-color: #6c757d;
    --success-color: #1cc88a;
    --border-radius: 12px;
    --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    --hover-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

/* Global Styles */
.bg-gradient-primary {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%) !important;
}

/* Header Styles */
.header-icon {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Section Cards */
.section-card {
    background: #fff;
    border-radius: var(--border-radius);
    padding: 2rem;
    border: 1px solid #eef1f6;
    box-shadow: var(--card-shadow);
}

.section-header {
    border-bottom: 1px solid #eef1f6;
    padding-bottom: 1.25rem;
}

.section-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(78, 115, 223, 0.1);
    border-radius: 8px;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
}

/* Form Controls */
.input-group-lg .form-control,
.input-group-lg .form-select,
.input-group-lg .input-group-text {
    padding: 0.75rem 1rem;
    font-size: 1rem;
    border-radius: 8px;
}

.input-group-text {
    background-color: #f8f9fc;
    border: 1px solid #e3e6f0;
    transition: all 0.3s ease;
}

.form-control,
.form-select {
    border: 1px solid #e3e6f0;
    transition: all 0.3s ease;
}

.form-control:focus,
.form-select:focus {
    box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.15);
    border-color: var(--primary-color);
}

/* Gejala Cards */
.gejala-card {
    border: 2px solid #f8f9fc;
    border-radius: var(--border-radius);
    transition: all 0.3s ease;
    background: #fff;
}

.gejala-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--hover-shadow);
    border-color: var(--primary-color);
}

.gejala-checkbox {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.gejala-checkbox:checked+.gejala-card-label .gejala-card-content {
    border-color: var(--primary-color);
    background-color: #f8fbff;
}

.gejala-card-label {
    display: block;
    cursor: pointer;
}

.gejala-card-content {
    border: 2px solid transparent;
    border-radius: var(--border-radius);
    transition: all 0.3s ease;
    height: 100%;
}

.gejala-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.form-check-indicator {
    opacity: 0;
    transition: opacity 0.3s ease;
    font-size: 1.25rem;
    margin-top: 2px;
}

.gejala-checkbox:checked+.gejala-card-label .form-check-indicator {
    opacity: 1;
}

/* Controls Section */
.controls-card {
    background: #f8f9fc;
}

/* Progress Bar */
.progress {
    background-color: #eaecf4;
}

.progress-bar-striped {
    background-image: linear-gradient(45deg, rgba(255, 255, 255, 0.15) 25%, transparent 25%, transparent 50%, rgba(255, 255, 255, 0.15) 50%, rgba(255, 255, 255, 0.15) 75%, transparent 75%, transparent);
    background-size: 1rem 1rem;
}

.progress-bar-animated {
    animation: progress-bar-stripes 1s linear infinite;
}

@keyframes progress-bar-stripes {
    0% {
        background-position: 1rem 0;
    }

    100% {
        background-position: 0 0;
    }
}

/* Buttons */
.btn-primary {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    border: none;
    border-radius: 8px;
    transition: all 0.3s ease;
    padding: 0.75rem 2rem;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(78, 115, 223, 0.4);
}

.btn-outline-secondary {
    border-radius: 8px;
    padding: 0.75rem 2rem;
    border-width: 2px;
}

/* Badge */
.badge {
    font-size: 0.85rem;
}

/* Action Section */
.action-section {
    border-top: 1px solid #eef1f6 !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }

    .section-card {
        padding: 1.5rem;
    }

    .header-icon {
        width: 50px;
        height: 50px;
    }

    .gejala-icon {
        width: 42px;
        height: 42px;
        font-size: 1rem;
    }

    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
        width: 100%;
    }

    .action-section .d-flex {
        gap: 1rem !important;
    }
}

@media (max-width: 576px) {
    .section-card {
        padding: 1.25rem;
    }

    .card-body {
        padding: 1.25rem !important;
    }

    .input-group-lg .form-control,
    .input-group-lg .form-select,
    .input-group-lg .input-group-text {
        padding: 0.625rem 0.875rem;
    }
}

/* Utilities */
.cursor-pointer {
    cursor: pointer;
}

.opacity-85 {
    opacity: 0.85;
}

.border-end-0 {
    border-right: 0 !important;
}

.border-start-0 {
    border-left: 0 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const gejalaCheckboxes = document.querySelectorAll('.gejala-checkbox');
    const selectAllCheckbox = document.getElementById('selectAll');
    const filterInput = document.getElementById('filterGejala');
    const gejalaContainer = document.getElementById('gejalaContainer');
    const gejalaItems = document.querySelectorAll('.gejala-item');
    const noResults = document.getElementById('noResults');
    const selectedCount = document.getElementById('selectedCount');
    const diagnosisForm = document.getElementById('diagnosisForm');
    const submitBtn = document.getElementById('submitBtn');
    const loadingState = document.getElementById('loadingState');

    // Update selected count
    function updateSelectedCount() {
        const selected = document.querySelectorAll('.gejala-checkbox:checked').length;
        selectedCount.textContent = selected;

        // Update progress
        const progress = Math.min((selected / gejalaCheckboxes.length) * 100, 100);
        const progressBar = document.querySelector('.progress-bar');
        progressBar.style.width = progress + '%';
        progressBar.setAttribute('aria-valuenow', progress);

        // Update progress text
        document.querySelector('.text-primary.fw-bold').textContent = Math.round(progress) + '% selesai';
    }

    // Select all gejala
    selectAllCheckbox.addEventListener('click', function() {
        const isChecked = this.checked;
        gejalaCheckboxes.forEach(checkbox => {
            checkbox.checked = isChecked;
            // Trigger change event to update UI
            const event = new Event('change', {
                bubbles: true
            });
            checkbox.dispatchEvent(event);
        });
        updateSelectedCount();
    });

    // Filter gejala
    filterInput.addEventListener('input', function() {
        const filter = this.value.toLowerCase().trim();
        let visibleCount = 0;

        gejalaItems.forEach(item => {
            const nama = item.querySelector('.gejala-nama').textContent.toLowerCase();
            const deskripsi = item.querySelector('.gejala-deskripsi')?.textContent
                .toLowerCase() || '';
            const kode = item.querySelector('.text-primary').textContent.toLowerCase();

            const isVisible = nama.includes(filter) || deskripsi.includes(filter) || kode
                .includes(filter);

            item.style.display = isVisible ? 'block' : 'none';
            if (isVisible) visibleCount++;
        });

        // Show/hide no results message
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        gejalaContainer.style.display = visibleCount === 0 ? 'none' : 'flex';
    });

    // Update count when checkboxes change
    gejalaCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    // Form submission with loading state
    diagnosisForm.addEventListener('submit', function(e) {
        const checkboxes = document.querySelectorAll('.gejala-checkbox:checked');

        if (checkboxes.length === 0) {
            e.preventDefault();
            showAlert('Pilih minimal satu gejala untuk melanjutkan diagnosis!', 'danger');

            // Scroll to gejala section
            document.querySelector('.section-card').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            return false;
        }

        // Show loading state
        submitBtn.disabled = true;
        loadingState.classList.remove('d-none');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    });

    // Alert function
    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show d-flex align-items-center mb-4`;
        alertDiv.innerHTML = `
            <i class="fas fa-${type === 'danger' ? 'exclamation-triangle' : 'info-circle'} me-2 fa-lg flex-shrink-0"></i>
            <div class="flex-grow-1 me-3">${message}</div>
            <button type="button" class="btn-close flex-shrink-0" data-bs-dismiss="alert"></button>
        `;

        // Insert after progress container
        const progressContainer = document.querySelector('.progress-container');
        progressContainer.parentNode.insertBefore(alertDiv, progressContainer.nextSibling);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }

    // Auto focus on first input
    document.getElementById('nama_pasien').focus();

    // Initialize count
    updateSelectedCount();

    // Add smooth scrolling for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>

<?= $this->include('templates/footer') ?>