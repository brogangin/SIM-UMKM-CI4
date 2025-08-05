<?= $this->extend("template/index"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Profil User</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
<<<<<<< HEAD
                <form class="form form-horizontal" action="" method="post" enctype="multipart/form-data">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="username">Username</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="username" class="form-control " name="username" placeholder="Username" value="Kelompok11">
                                <div class=" invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="nama">Nama</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="nama" class="form-control " name="nama" placeholder="Nama" value="Kelompok11">
                                <div class=" invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>
=======
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form class="form form-horizontal" action="<?= base_url('akun/profil/update') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="username">Username <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" 
                                       id="username" 
                                       class="form-control <?= isset($validation) && $validation->hasError('username') ? 'is-invalid' : '' ?>" 
                                       name="username" 
                                       placeholder="Username" 
                                       value="<?= old('username', esc($user['username'])) ?>" 
                                       required>
                                <?php if (isset($validation) && $validation->hasError('username')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('username') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4">
                                <label for="nama">Nama <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" 
                                       id="nama" 
                                       class="form-control <?= isset($validation) && $validation->hasError('nama') ? 'is-invalid' : '' ?>" 
                                       name="nama" 
                                       placeholder="Nama" 
                                       value="<?= old('nama', esc($user['nama'])) ?>" 
                                       required>
                                <?php if (isset($validation) && $validation->hasError('nama')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('nama') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

>>>>>>> 83b8f8e (comit final)
                            <div class="col-md-4">
                                <label for="email">Email</label>
                            </div>
                            <div class="col-md-8 form-group">
<<<<<<< HEAD
                                <input type="email" id="email" class="form-control " name="email" placeholder="email" value="Kelompok11@gmail.com">
                                <div class=" invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="telp">No Telp</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="number" id="telp" class="form-control " name="telp" placeholder="No Telp" value="628123456789">
                                <div class=" invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
=======
                                <input type="email" 
                                       id="email" 
                                       class="form-control <?= isset($validation) && $validation->hasError('email') ? 'is-invalid' : '' ?>" 
                                       name="email" 
                                       placeholder="Email" 
                                       value="<?= old('email', esc($user['email'])) ?>">
                                <?php if (isset($validation) && $validation->hasError('email')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('email') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4">
                                <label for="no_telepon">No Telp</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" 
                                       id="no_telepon" 
                                       class="form-control <?= isset($validation) && $validation->hasError('no_telepon') ? 'is-invalid' : '' ?>" 
                                       name="no_telepon" 
                                       placeholder="No Telepon" 
                                       value="<?= old('no_telepon', esc($user['no_telepon'])) ?>">
                                <?php if (isset($validation) && $validation->hasError('no_telepon')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('no_telepon') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4">
                                <label for="role">Role</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" 
                                       id="role" 
                                       class="form-control" 
                                       value="<?= ucfirst(esc($user['role'])) ?>" 
                                       readonly 
                                       style="background-color: #f8f9fa;">
                                <small class="text-muted">Role tidak dapat diubah</small>
                            </div>

                            <div class="col-md-12">
                                <hr>
                                <h6 class="text-muted">Ubah Password (Opsional)</h6>
                            </div>

                            <div class="col-md-4">
                                <label for="password">Password Baru</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="password" 
                                       id="password" 
                                       class="form-control <?= isset($validation) && $validation->hasError('password') ? 'is-invalid' : '' ?>" 
                                       name="password" 
                                       placeholder="Kosongkan jika tidak ingin mengubah password">
                                <?php if (isset($validation) && $validation->hasError('password')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('password') ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4">
                                <label for="password_confirm">Konfirmasi Password</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="password" 
                                       id="password_confirm" 
                                       class="form-control <?= isset($validation) && $validation->hasError('password_confirm') ? 'is-invalid' : '' ?>" 
                                       name="password_confirm" 
                                       placeholder="Konfirmasi password baru">
                                <?php if (isset($validation) && $validation->hasError('password_confirm')): ?>
                                    <div class="invalid-feedback">
                                        <?= $validation->getError('password_confirm') ?>
                                    </div>
                                <?php endif; ?>
>>>>>>> 83b8f8e (comit final)
                            </div>

                            <div class="col-sm-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">
<<<<<<< HEAD
                                    Submit
                                </button>
                                <button type="reset" class="btn btn-light-secondary me-1 mb-1">
                                    Reset
=======
                                    <i class="bi bi-check-circle"></i> Update Profil
                                </button>
                                <button type="reset" class="btn btn-light-secondary me-1 mb-1">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
>>>>>>> 83b8f8e (comit final)
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>