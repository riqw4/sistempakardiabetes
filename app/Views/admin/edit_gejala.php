<?php 
$sidebarActive = 'gejala'; 
?>
<?= $this->include('admin/templates/header') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Gejala</h1>
    <a href="<?= base_url('/admin/gejala') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Gejala</h6>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('/admin/gejala/edit/' . $gejala['id']) ?>">
                    <div class="form-group">
                        <label for="kode_gejala" class="font-weight-bold">Kode Gejala *</label>
                        <input type="text" class="form-control" id="kode_gejala" name="kode_gejala"
                            value="<?= old('kode_gejala', $gejala['kode_gejala']) ?>" required>
                        <small class="form-text text-muted">Kode gejala unik</small>
                    </div>

                    <div class="form-group">
                        <label for="nama_gejala" class="font-weight-bold">Nama Gejala *</label>
                        <input type="text" class="form-control" id="nama_gejala" name="nama_gejala"
                            value="<?= old('nama_gejala', $gejala['nama_gejala']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi" class="font-weight-bold">Deskripsi Gejala</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi"
                            rows="4"><?= old('deskripsi', $gejala['deskripsi']) ?></textarea>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Gejala
                        </button>
                        <a href="<?= base_url('/admin/gejala') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Gejala</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="gejala-icon mb-2">
                        <i class="fas fa-<?= getGejalaIconByKode($gejala['kode_gejala']) ?> fa-2x text-white"></i>
                    </div>
                    <h6><?= $gejala['kode_gejala'] ?></h6>
                    <p class="text-muted small"><?= $gejala['nama_gejala'] ?></p>
                </div>

                <div class="alert alert-info small">
                    <strong>Status:</strong><br>
                    <?php if ($gejala['created_at']): ?>
                    Dibuat: <?= date('d/m/Y H:i', strtotime($gejala['created_at'])) ?><br>
                    <?php endif; ?>
                    <?php if ($gejala['updated_at'] && $gejala['updated_at'] != $gejala['created_at']): ?>
                    Diupdate: <?= date('d/m/Y H:i', strtotime($gejala['updated_at'])) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus on nama_gejala field
    document.getElementById('nama_gejala').focus();
});
</script>

<?= $this->include('admin/templates/footer') ?>