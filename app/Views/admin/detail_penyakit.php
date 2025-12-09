<?php 
$sidebarActive = 'penyakit'; 
?>
<?= $this->include('admin/templates/header') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Penyakit</h1>
        <a href="<?= base_url('/admin/penyakit') ?>"
            class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Penyakit</h6>
                    <div>
                        <a href="<?= base_url('/admin/penyakit/edit/'.$penyakit['id']) ?>"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Kode Penyakit</h6>
                            <p class="fw-bold text-primary"><?= $penyakit['kode_penyakit'] ?></p>
                        </div>
                        <div class="col-md-6">
                            <h6>Nama Penyakit</h6>
                            <p class="fw-bold"><?= $penyakit['nama_penyakit'] ?></p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <h6>Deskripsi</h6>
                            <p class="text-justify"><?= nl2br($penyakit['deskripsi']) ?></p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <h6>Solusi & Penanganan</h6>
                            <div class="bg-light p-3 rounded">
                                <?= nl2br($penyakit['solusi']) ?>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($penyakit['pencegahan'])): ?>
                    <div class="row">
                        <div class="col-12">
                            <h6>Tindakan Pencegahan</h6>
                            <div class="bg-light p-3 rounded">
                                <?= nl2br($penyakit['pencegahan']) ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas <?= getPenyakitIcon($penyakit['kode_penyakit']) ?> fa-3x text-primary mb-3"></i>
                        <h5><?= $penyakit['nama_penyakit'] ?></h5>
                        <span class="badge bg-primary"><?= $penyakit['kode_penyakit'] ?></span>
                    </div>

                    <div class="alert alert-info small">
                        <strong>Catatan:</strong><br>
                        Penyakit ini digunakan dalam sistem diagnosis untuk menentukan jenis diabetes berdasarkan gejala
                        yang dipilih.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('admin/templates/footer') ?>