<?= $this->extend("template/index"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title"><?= $umkm_profile ? 'Edit Profil UMKM' : 'Buat Profil UMKM' ?></h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                
                <form class="form form-horizontal" action="<?= $umkm_profile ? '/umkm/profil-umkm/update/' . $umkm_profile['umkm_id'] : '/umkm/profil-umkm/store' ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-body">
                        <div class="row">

                            <div class="col-md-4">
                                <label for="nama">Nama Usaha</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="nama" class="form-control" name="nama_usaha" placeholder="Nama Usaha" value="<?= $umkm_profile ? esc($umkm_profile['nama_usaha']) : '' ?>" required>
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="jenis">Jenis Usaha</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="jenis" class="form-control" name="jenis_usaha" placeholder="Jenis Usaha" value="<?= $umkm_profile ? esc($umkm_profile['jenis_usaha']) : '' ?>">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="alamat">Alamat</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="alamat" class="form-control" name="alamat" placeholder="Alamat" value="<?= $umkm_profile ? esc($umkm_profile['alamat']) : '' ?>">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="tahun">Tahun Berdiri</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="number" id="tahun" class="form-control" name="tahun_berdiri" placeholder="Tahun Berdiri" value="<?= $umkm_profile ? esc($umkm_profile['tahun_berdiri']) : '' ?>" min="1900" max="2030">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="karyawan">Jumlah Karyawan</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="number" id="karyawan" class="form-control" name="jumlah_karyawan" placeholder="Jumlah Karyawan" value="<?= $umkm_profile ? esc($umkm_profile['jumlah_karyawan']) : '' ?>" min="0">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="status">Status Binaan</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input disabled type="text" id="status" class="form-control" name="status" placeholder="Status Binaan" value="<?= $umkm_profile ? ucfirst($umkm_profile['status_binaan']) : 'Pending' ?>">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">
                                    <?= $umkm_profile ? 'Update Profil' : 'Simpan Profil' ?>
                                </button>
                                <button type="reset" class="btn btn-light-secondary me-1 mb-1">
                                    Reset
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