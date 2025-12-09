<?php 
$sidebarActive = 'basis_pengetahuan'; 
?>
<?= $this->include('admin/templates/header') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Basis Pengetahuan</h1>

</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Tambah Basis Pengetahuan</h6>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('/admin/basis-pengetahuan/tambah') ?>" id="basisForm">
                    <div class="form-group">
                        <label for="penyakit_id" class="font-weight-bold">Penyakit *</label>
                        <select class="form-control select2" id="penyakit_id" name="penyakit_id" required>
                            <option value="">Pilih Penyakit</option>
                            <?php foreach ($penyakit as $p): ?>
                            <option value="<?= $p['id'] ?>" data-kode="<?= $p['kode_penyakit'] ?>">
                                <?= $p['kode_penyakit'] ?> - <?= $p['nama_penyakit'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="gejala_id" class="font-weight-bold">Gejala *</label>
                        <select class="form-control select2" id="gejala_id" name="gejala_id" required>
                            <option value="">Pilih Gejala</option>
                            <?php foreach ($gejala as $g): ?>
                            <option value="<?= $g['id'] ?>" data-kode="<?= $g['kode_gejala'] ?>">
                                <?= $g['kode_gejala'] ?> - <?= $g['nama_gejala'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="probabilitas" class="font-weight-bold">Probabilitas *</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="probabilitas" name="probabilitas"
                                step="0.0001" min="0" max="1" value="0.5000" required placeholder="0.0000 - 1.0000">
                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <small class="form-text text-muted">
                            Nilai probabilitas antara 0.0000 sampai 1.0000
                        </small>

                        <!-- Probability Slider -->
                        <div class="mt-3">
                            <label class="d-block">Atur Probabilitas:</label>
                            <input type="range" class="form-range" id="probabilitasSlider" min="0" max="100" step="1"
                                value="50" oninput="updateProbability(this.value)">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">0%</small>
                                <small class="text-muted">50%</small>
                                <small class="text-muted">100%</small>
                            </div>
                        </div>

                        <!-- Preset Probabilities -->
                        <div class="mt-3">
                            <label class="d-block mb-2">Preset Probabilitas:</label>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary"
                                    onclick="setProbability(0.1)">Rendah (10%)</button>
                                <button type="button" class="btn btn-outline-warning"
                                    onclick="setProbability(0.5)">Sedang (50%)</button>
                                <button type="button" class="btn btn-outline-success"
                                    onclick="setProbability(0.8)">Tinggi (80%)</button>
                                <button type="button" class="btn btn-outline-danger"
                                    onclick="setProbability(0.95)">Sangat Tinggi (95%)</button>
                            </div>
                        </div>
                    </div>

                    <!-- Relationship Preview -->
                    <div class="alert alert-info mt-4" id="relationshipPreview" style="display: none;">
                        <h6 class="alert-heading">Preview Relasi:</h6>
                        <div id="previewContent"></div>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Pengetahuan
                        </button>
                        <a href="<?= base_url('/admin/basis-pengetahuan') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Probabilitas</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-percentage fa-2x text-primary mb-2"></i>
                    <h6>Nilai Probabilitas</h6>
                </div>

                <div class="probability-guide">
                    <div class="d-flex align-items-center mb-2 p-2 border rounded">
                        <span class="badge badge-danger mr-2">0.90 - 1.00</span>
                        <small>Sangat Tinggi</small>
                    </div>
                    <div class="d-flex align-items-center mb-2 p-2 border rounded">
                        <span class="badge badge-warning mr-2">0.70 - 0.89</span>
                        <small>Tinggi</small>
                    </div>
                    <div class="d-flex align-items-center mb-2 p-2 border rounded">
                        <span class="badge badge-info mr-2">0.40 - 0.69</span>
                        <small>Sedang</small>
                    </div>
                    <div class="d-flex align-items-center mb-2 p-2 border rounded">
                        <span class="badge badge-secondary mr-2">0.10 - 0.39</span>
                        <small>Rendah</small>
                    </div>
                    <div class="d-flex align-items-center p-2 border rounded">
                        <span class="badge badge-light mr-2">0.00 - 0.09</span>
                        <small>Sangat Rendah</small>
                    </div>
                </div>

                <div class="alert alert-warning small mt-3">
                    <strong>Tips:</strong><br>
                    - Nilai probabilitas menunjukkan seberapa kuat hubungan antara gejala dan penyakit<br>
                    - Gunakan nilai tinggi untuk gejala yang sangat khas<br>
                    - Nilai rendah untuk gejala yang kurang spesifik
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="h5 text-primary"><?= count($penyakit) ?></div>
                        <small class="text-muted">Jenis Penyakit</small>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="h5 text-success"><?= count($gejala) ?></div>
                        <small class="text-muted">Total Gejala</small>
                    </div>
                    <div class="col-12">
                        <div class="progress mb-2">
                            <div class="progress-bar bg-info" role="progressbar" style="width: 60%"></div>
                        </div>
                        <small class="text-muted">60% relasi terisi</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Probability functions
function updateProbability(value) {
    const probability = (value / 100).toFixed(4);
    document.getElementById('probabilitas').value = probability;
    updatePreview();
}

function setProbability(value) {
    document.getElementById('probabilitas').value = value.toFixed(4);
    document.getElementById('probabilitasSlider').value = value * 100;
    updatePreview();
}

function updatePreview() {
    const penyakitSelect = document.getElementById('penyakit_id');
    const gejalaSelect = document.getElementById('gejala_id');
    const probability = document.getElementById('probabilitas').value;

    if (penyakitSelect.value && gejalaSelect.value) {
        const penyakitText = penyakitSelect.options[penyakitSelect.selectedIndex].text;
        const gejalaText = gejalaSelect.options[gejalaSelect.selectedIndex].text;

        document.getElementById('previewContent').innerHTML = `
            <strong>Relasi:</strong> ${penyakitText} ↔ ${gejalaText}<br>
            <strong>Probabilitas:</strong> <span class="badge badge-primary">${(probability * 100).toFixed(2)}%</span>
        `;
        document.getElementById('relationshipPreview').style.display = 'block';
    } else {
        document.getElementById('relationshipPreview').style.display = 'none';
    }
}

// Event listeners
document.getElementById('penyakit_id').addEventListener('change', updatePreview);
document.getElementById('gejala_id').addEventListener('change', updatePreview);
document.getElementById('probabilitas').addEventListener('input', function() {
    const value = parseFloat(this.value) * 100;
    if (!isNaN(value)) {
        document.getElementById('probabilitasSlider').value = value;
    }
    updatePreview();
});

// Form validation
document.getElementById('basisForm').addEventListener('submit', function(e) {
    const probability = parseFloat(document.getElementById('probabilitas').value);

    if (probability < 0 || probability > 1) {
        e.preventDefault();
        alert('Probabilitas harus antara 0.0000 dan 1.0000');
        return false;
    }
});

// Initialize Select2 (if using Select2)
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Pilih opsi",
        allowClear: true
    });
});

// Initialize preview
updatePreview();
</script>

<style>
.select2-container .select2-selection--single {
    height: 38px !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px !important;
}

.probability-guide .badge {
    min-width: 80px;
}
</style>

<?= $this->include('admin/templates/footer') ?>