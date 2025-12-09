<?php 
$sidebarActive = 'gejala'; 
?>
<?= $this->include('admin/templates/header') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen Gejala</h1>
    <div>
        <a href="<?= base_url('/admin/gejala/tambah') ?>"
            class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Gejala
        </a>
    </div>
</div>

<!-- Notifications -->
<?php if (session()->getFlashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    <?= session()->getFlashdata('success') ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i>
    <?= session()->getFlashdata('error') ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<!-- Search and Filter -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="get" action="<?= base_url('/admin/gejala') ?>" class="form-inline">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Cari gejala..."
                            value="<?= $search ?? '' ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Gejala Diabetes</h6>
        <span class="badge badge-primary">Total: <?= $total ?? count($gejala) ?> Gejala</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode Gejala</th>
                        <th width="35%">Nama Gejala</th>
                        <th width="30%">Deskripsi</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($gejala)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="py-4">
                                <i class="fas fa-list-alt fa-3x text-gray-300 mb-3"></i>
                                <h5 class="text-muted">Belum ada data gejala</h5>
                                <p class="text-muted">Silakan tambahkan gejala pertama Anda</p>
                                <a href="<?= base_url('/admin/gejala/tambah') ?>" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Tambah Gejala
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($gejala as $index => $item): ?>
                    <tr>
                        <td class="text-center"><?= $index + 1 ?></td>
                        <td>
                            <span class="badge badge-primary font-weight-normal">
                                <i class="fas fa-<?= getGejalaIconByKode($item['kode_gejala']) ?> me-1"></i>
                                <?= esc($item['kode_gejala']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="font-weight-bold text-gray-800"><?= esc($item['nama_gejala']) ?></div>
                        </td>
                        <td>
                            <?php if (!empty($item['deskripsi'])): ?>
                            <small class="text-muted"><?= esc($item['deskripsi']) ?></small>
                            <?php else: ?>
                            <span class="text-muted font-italic">Tidak ada deskripsi</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="<?= base_url('/admin/gejala/edit/' . $item['id']) ?>" class="btn btn-warning"
                                    title="Edit Gejala">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('/admin/gejala/hapus/' . $item['id']) ?>" class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus gejala <?= esc($item['nama_gejala']) ?>?')"
                                    title="Hapus Gejala">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if (isset($pager) && $pager): ?>
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted">
                Menampilkan <?= count($gejala) ?> dari <?= $pager->getTotal() ?> data
            </div>
            <nav>
                <?= $pager->links() ?>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" role="dialog" aria-labelledby="exportModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportModalLabel">Export Data Gejala</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Pilih format export:</p>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="exportFormat" id="formatPDF" value="pdf" checked>
                    <label class="form-check-label" for="formatPDF">
                        <i class="fas fa-file-pdf text-danger me-2"></i>PDF Document
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="exportFormat" id="formatExcel" value="excel">
                    <label class="form-check-label" for="formatExcel">
                        <i class="fas fa-file-excel text-success me-2"></i>Excel Spreadsheet
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="exportData()">
                    <i class="fas fa-download me-2"></i>Export
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function exportData() {
    const format = document.querySelector('input[name="exportFormat"]:checked').value;
    alert(`Export data dalam format ${format.toUpperCase()} akan segera diunduh.`);
    // In real implementation, this would trigger file download
    $('#exportModal').modal('hide');
}

// Auto-hide alerts
setTimeout(() => {
    $('.alert').alert('close');
}, 5000);

// DataTable initialization (if using DataTables)
$(document).ready(function() {
    $('#dataTable').DataTable({
        "pageLength": 25,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
        }
    });
});
</script>

<?= $this->include('admin/templates/footer') ?>