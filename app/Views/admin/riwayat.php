<?php 
$sidebarActive = 'riwayat'; 
?>
<?= $this->include('admin/templates/header') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Riwayat Diagnosis</h1>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Diagnosis Pasien</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Kode Diagnosis</th>
                        <th>Nama Pasien</th>
                        <th>Usia</th>
                        <th>Jenis Kelamin</th>
                        <th>Hasil</th>
                        <th>Persentase</th>
                        <th>Tanggal</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($diagnosis)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-file-medical fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">Belum ada data diagnosis</p>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($diagnosis as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <span class="badge badge-primary"><?= $item['kode_diagnosis'] ?></span>
                        </td>
                        <td><?= esc($item['nama_pasien']) ?></td>
                        <td><?= $item['usia'] ?> tahun</td>
                        <td>
                            <?= $item['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?>
                        </td>
                        <td>
                            <?php 
                                $hasil = json_decode($item['hasil_diagnosis'], true);
                                if ($hasil && isset($hasil['penyakit']['nama_penyakit'])) {
                                    echo '<span class="badge badge-success">' . esc($hasil['penyakit']['nama_penyakit']) . '</span>';
                                } else {
                                    echo '<span class="badge badge-secondary">Tidak diketahui</span>';
                                }
                            ?>
                        </td>
                        <td>
                            <span class="badge badge-info"><?= number_format($item['persentase'], 2) ?>%</span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></td>
                        <!-- ... kode sebelumnya ... -->
                        <td>
                            <a href="<?= base_url('/admin/riwayat/' . $item['id']) ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <a href="<?= base_url('/admin/riwayat/hapus/' . $item['id']) ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data diagnosis ini?')">
                                <i class="fas fa-trash"></i> Hapus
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