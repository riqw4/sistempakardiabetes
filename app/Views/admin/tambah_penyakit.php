<?php 
$sidebarActive = 'penyakit'; 
?>
<?= $this->include('admin/templates/header') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Penyakit Baru</h1>
        <a href="<?= base_url('/admin/penyakit') ?>"
            class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Penyakit</h6>
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('/admin/penyakit/tambah') ?>">
                        <div class="form-group">
                            <label for="kode_penyakit">Kode Penyakit *</label>
                            <input type="text" class="form-control" id="kode_penyakit" name="kode_penyakit"
                                value="<?= old('kode_penyakit', $next_kode ?? '') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="nama_penyakit">Nama Penyakit *</label>
                            <input type="text" class="form-control" id="nama_penyakit" name="nama_penyakit"
                                value="<?= old('nama_penyakit') ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="deskripsi">Deskripsi Penyakit</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi"
                                rows="4"><?= old('deskripsi') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="solusi">Solusi & Penanganan</label>
                            <textarea class="form-control" id="solusi" name="solusi"
                                rows="4"><?= old('solusi') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="pencegahan">Tindakan Pencegahan</label>
                            <textarea class="form-control" id="pencegahan" name="pencegahan"
                                rows="3"><?= old('pencegahan') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Penyakit
                        </button>
                        <a href="<?= base_url('/admin/penyakit') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted">
                        <i class="fas fa-info-circle me-2"></i>
                        Tambahkan penyakit baru ke dalam sistem diagnosis.
                    </p>
                    <div class="alert alert-info small">
                        <strong>Tips:</strong><br>
                        - Kode penyakit harus unik<br>
                        - Deskripsi harus jelas dan informatif<br>
                        - Solusi dan pencegahan harus praktis
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/templates/footer') ?>