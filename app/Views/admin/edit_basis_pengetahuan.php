<?php 
$sidebarActive = 'basis_pengetahuan'; 
?>
<?= $this->include('admin/templates/header') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Basis Pengetahuan</h1>
    <a href="<?= base_url('/admin/basis-pengetahuan') ?>"
        class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Basis Pengetahuan</h6>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('/admin/basis-pengetahuan/edit/' . $pengetahuan['id']) ?>">
                    <div class="form-group">
                        <label class="font-weight-bold">Penyakit</label>
                        <input type="text" class="form-control"
                            value="<?= $pengetahuan['nama_penyakit'] ?> (<?= $pengetahuan['kode_penyakit'] ?>)"
                            readonly>
                        <small class="form-text text-muted">Penyakit tidak dapat diubah</small>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Gejala</label>
                        <input type="text" class="form-control"
                            value="<?= $pengetahuan['nama_gejala'] ?> (<?= $pengetahuan['kode_gejala'] ?>)" readonly>
                        <small class="form-text text-muted">Gejala tidak dapat diubah</small>
                    </div>

                    <div class="form-group">
                        <label for="probabilitas" class="font-weight-bold">Probabilitas</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="probabilitas" name="probabilitas"
                                step="0.0001" min="0" max="1"
                                value="<?= old('probabilitas', $pengetahuan['probabilitas']) ?>" required
                                placeholder="0.0000 - 1.0000">
                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <small class="form-text text-muted">
                            Nilai probabilitas antara 0.0000 sampai 1.0000
                        </small>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Pengetahuan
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
                <h6 class="m-0 font-weight-bold text-primary">Detail Relasi</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-link fa-2x text-primary mb-2"></i>
                    <h6>Relasi Penyakit - Gejala</h6>
                </div>

                <div class="mb-3 p-3 bg-light rounded">
                    <strong>Penyakit:</strong><br>
                    <?= esc($pengetahuan['nama_penyakit']) ?><br>
                    <small class="text-muted"><?= esc($pengetahuan['kode_penyakit']) ?></small>
                </div>

                <div class="mb-3 p-3 bg-light rounded">
                    <strong>Gejala:</strong><br>
                    <?= esc($pengetahuan['nama_gejala']) ?><br>
                    <small class="text-muted"><?= esc($pengetahuan['kode_gejala']) ?></small>
                </div>

                <div class="p-3 bg-info text-white rounded">
                    <strong>Probabilitas Saat Ini:</strong><br>
                    <span class="h5"><?= number_format($pengetahuan['probabilitas'] * 100, 2) ?>%</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const probabilitasInput = document.getElementById('probabilitas');

    probabilitasInput.addEventListener('change', function() {
        let value = parseFloat(this.value);
        if (value < 0) this.value = 0;
        if (value > 1) this.value = 1;
        if (isNaN(value)) this.value = 0;
    });
});
</script>

<?= $this->include('admin/templates/footer') ?>