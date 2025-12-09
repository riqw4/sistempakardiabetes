<?php 
$sidebarActive = 'gejala'; 
?>
<?= $this->include('admin/templates/header') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Gejala Baru</h1>
    <a href="<?= base_url('/admin/gejala') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Tambah Gejala</h6>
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

                <form method="post" action="<?= base_url('/admin/gejala/tambah') ?>">
                    <div class="form-group">
                        <label for="kode_gejala" class="font-weight-bold">Kode Gejala *</label>
                        <input type="text" class="form-control" id="kode_gejala" name="kode_gejala"
                            value="<?= $next_kode ?? '' ?>" required readonly
                            placeholder="Kode gejala akan digenerate otomatis">
                        <small class="form-text text-muted">Kode gejala unik yang akan digunakan dalam sistem</small>
                    </div>

                    <div class="form-group">
                        <label for="nama_gejala" class="font-weight-bold">Nama Gejala *</label>
                        <input type="text" class="form-control" id="nama_gejala" name="nama_gejala"
                            value="<?= old('nama_gejala') ?>" required
                            placeholder="Masukkan nama gejala (contoh: Sering Haus)">
                        <small class="form-text text-muted">Nama gejala yang mudah dipahami</small>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi" class="font-weight-bold">Deskripsi Gejala</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"
                            placeholder="Masukkan deskripsi detail tentang gejala ini"><?= old('deskripsi') ?></textarea>
                        <small class="form-text text-muted">Deskripsi optional untuk penjelasan lebih detail</small>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Gejala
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
                <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-info-circle fa-2x text-primary mb-2"></i>
                    <h6>Panduan Pengisian</h6>
                </div>

                <div class="alert alert-info small">
                    <strong>Tips:</strong><br>
                    - Kode gejala akan digenerate otomatis oleh sistem<br>
                    - Nama gejala harus jelas dan deskriptif<br>
                    - Deskripsi membantu dalam memahami gejala secara detail<br>
                    - Pastikan gejala belum ada dalam sistem sebelumnya
                </div>

                <div class="alert alert-warning small">
                    <strong>Perhatian:</strong><br>
                    Gejala yang sudah digunakan dalam basis pengetahuan tidak dapat dihapus
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus on nama_gejala field
    document.getElementById('nama_gejala').focus();

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const namaGejala = document.getElementById('nama_gejala').value.trim();

        if (!namaGejala) {
            e.preventDefault();
            alert('Nama gejala harus diisi!');
            return false;
        }
    });
});
</script>

<?= $this->include('admin/templates/footer') ?>