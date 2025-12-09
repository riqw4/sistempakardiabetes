<?php 
$sidebarActive = 'penyakit'; 
?>
<?= $this->include('admin/templates/header') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen Penyakit</h1>
    <a href="<?= base_url('/admin/penyakit/tambah') ?>"
        class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Penyakit
    </a>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Penyakit Diabetes</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode Penyakit</th>
                        <th>Nama Penyakit</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($penyakit)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <i class="fas fa-disease fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">Belum ada data penyakit</p>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($penyakit as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><strong><?= esc($item['kode_penyakit']) ?></strong></td>
                        <td><?= esc($item['nama_penyakit']) ?></td>
                        <!-- ... kode sebelumnya ... -->
                        <td>
                            <a href="<?= base_url('/admin/penyakit/detail/' . $item['id']) ?>"
                                class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <a href="<?= base_url('/admin/penyakit/edit/' . $item['id']) ?>"
                                class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                        <!-- ... kode setelahnya ... -->
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('admin/templates/footer') ?>