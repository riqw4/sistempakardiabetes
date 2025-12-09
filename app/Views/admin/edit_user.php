<?= $this->extend('admin/templates/header') ?>

<?= $this->section('content') ?>
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-edit mr-2"></i>Edit User
        </h1>
        <a href="<?= base_url('/admin/users') ?>" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar User
        </a>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit User</h6>
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                    <?php endif; ?>

                    <form action="<?= base_url('/admin/users/update/' . $user['id']) ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap *</label>
                                    <input type="text"
                                        class="form-control <?= session('errors.nama') ? 'is-invalid' : '' ?>" id="nama"
                                        name="nama" value="<?= old('nama', $user['nama']) ?>" required>
                                    <?php if (session('errors.nama')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.nama') ?>
                                    </div>
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">Username *</label>
                                    <input type="text"
                                        class="form-control <?= session('errors.username') ? 'is-invalid' : '' ?>"
                                        id="username" name="username" value="<?= old('username', $user['username']) ?>"
                                        required>
                                    <?php if (session('errors.username')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.username') ?>
                                    </div>
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>"
                                id="email" name="email" value="<?= old('email', $user['email']) ?>" required>
                            <?php if (session('errors.email')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.email') ?>
                            </div>
                            <?php endif ?>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role">Role *</label>
                                    <select class="form-control <?= session('errors.role') ? 'is-invalid' : '' ?>"
                                        id="role" name="role" required>
                                        <option value="">Pilih Role</option>
                                        <option value="admin"
                                            <?= old('role', $user['role']) == 'admin' ? 'selected' : '' ?>>Admin
                                        </option>
                                        <option value="user"
                                            <?= old('role', $user['role']) == 'user' ? 'selected' : '' ?>>User</option>
                                        <option value="dokter"
                                            <?= old('role', $user['role']) == 'dokter' ? 'selected' : '' ?>>Dokter
                                        </option>
                                    </select>
                                    <?php if (session('errors.role')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.role') ?>
                                    </div>
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status *</label>
                                    <select class="form-control <?= session('errors.status') ? 'is-invalid' : '' ?>"
                                        id="status" name="status" required>
                                        <option value="1"
                                            <?= old('status', $user['status']) == '1' ? 'selected' : '' ?>>Aktif
                                        </option>
                                        <option value="0"
                                            <?= old('status', $user['status']) == '0' ? 'selected' : '' ?>>Nonaktif
                                        </option>
                                    </select>
                                    <?php if (session('errors.status')): ?>
                                    <div class="invalid-feedback">
                                        <?= session('errors.status') ?>
                                    </div>
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Password (Kosongkan jika tidak ingin mengubah)</label>
                            <input type="password"
                                class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" id="password"
                                name="password" value="<?= old('password') ?>">
                            <small class="form-text text-muted">Minimal 6 karakter</small>
                            <?php if (session('errors.password')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.password') ?>
                            </div>
                            <?php endif ?>
                        </div>

                        <div class="form-group">
                            <label for="pass_confirm">Konfirmasi Password</label>
                            <input type="password"
                                class="form-control <?= session('errors.pass_confirm') ? 'is-invalid' : '' ?>"
                                id="pass_confirm" name="pass_confirm" value="<?= old('pass_confirm') ?>">
                            <?php if (session('errors.pass_confirm')): ?>
                            <div class="invalid-feedback">
                                <?= session('errors.pass_confirm') ?>
                            </div>
                            <?php endif ?>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update User
                            </button>
                            <a href="<?= base_url('/admin/users') ?>" class="btn btn-secondary">
                                <i class="fas fa-times mr-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi User</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <img class="img-profile rounded-circle user-profile mb-3"
                            src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama']) ?>&background=667eea&color=fff&size=128"
                            alt="Profile" style="width: 100px; height: 100px;">
                        <h5 class="font-weight-bold"><?= $user['nama'] ?></h5>
                        <p class="text-muted">@<?= $user['username'] ?></p>
                        <span
                            class="badge badge-<?= $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'dokter' ? 'warning' : 'primary') ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                        <span class="badge badge-<?= $user['status'] ? 'success' : 'secondary' ?> ml-1">
                            <?= $user['status'] ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </div>
                    <hr>
                    <div class="small">
                        <p><i class="fas fa-envelope mr-2"></i><?= $user['email'] ?></p>
                        <p><i class="fas fa-calendar mr-2"></i>Dibuat:
                            <?= date('d M Y', strtotime($user['created_at'])) ?></p>
                        <?php if ($user['updated_at'] != $user['created_at']): ?>
                        <p><i class="fas fa-edit mr-2"></i>Diupdate:
                            <?= date('d M Y', strtotime($user['updated_at'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>