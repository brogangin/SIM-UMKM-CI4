<?= $this->extend("template/index"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
<<<<<<< HEAD
            <h4 class="card-title">Form Ubah Data</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form form-horizontal" action="/dokumen/edit/01" method="post" enctype="multipart/form-data">
=======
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
>>>>>>> 83b8f8e (comit final)
                    <div class="form-body">
                        <div class="row">

                            <div class="col-md-4">
                                <label for="nama">Nama Usaha</label>
                            </div>
                            <div class="col-md-8 form-group">
<<<<<<< HEAD
                                <input type="text" id="nama" class="form-control " name="nama" placeholder="Nama Usaha" value="">
=======
                                <input type="text" id="nama" class="form-control" name="nama_usaha" placeholder="Nama Usaha" value="<?= $umkm_profile ? esc($umkm_profile['nama_usaha']) : '' ?>" required>
>>>>>>> 83b8f8e (comit final)
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="jenis">Jenis Usaha</label>
                            </div>
                            <div class="col-md-8 form-group">
<<<<<<< HEAD
                                <input type="text" id="jenis" class="form-control " name="jenis" placeholder="Jenis Usaha" value="">
=======
                                <input type="text" id="jenis" class="form-control" name="jenis_usaha" placeholder="Jenis Usaha" value="<?= $umkm_profile ? esc($umkm_profile['jenis_usaha']) : '' ?>">
>>>>>>> 83b8f8e (comit final)
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="alamat">Alamat</label>
                            </div>
                            <div class="col-md-8 form-group">
<<<<<<< HEAD
                                <input type="text" id="alamat" class="form-control " name="alamat" placeholder="Alamat" value="">
=======
                                <input type="text" id="alamat" class="form-control" name="alamat" placeholder="Alamat" value="<?= $umkm_profile ? esc($umkm_profile['alamat']) : '' ?>">
>>>>>>> 83b8f8e (comit final)
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="tahun">Tahun Berdiri</label>
                            </div>
                            <div class="col-md-8 form-group">
<<<<<<< HEAD
                                <input type="number" id="tahun" class="form-control " name="tahun" placeholder="Tahun Berdiri" value="" max="2025">
=======
                                <input type="number" id="tahun" class="form-control" name="tahun_berdiri" placeholder="Tahun Berdiri" value="<?= $umkm_profile ? esc($umkm_profile['tahun_berdiri']) : '' ?>" min="1900" max="2030">
>>>>>>> 83b8f8e (comit final)
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="karyawan">Jumlah Karyawan</label>
                            </div>
                            <div class="col-md-8 form-group">
<<<<<<< HEAD
                                <input type="number" id="karyawan" class="form-control " name="karyawan" placeholder="Jumlah Karyawan" value="" min="1">
=======
                                <input type="number" id="karyawan" class="form-control" name="jumlah_karyawan" placeholder="Jumlah Karyawan" value="<?= $umkm_profile ? esc($umkm_profile['jumlah_karyawan']) : '' ?>" min="0">
>>>>>>> 83b8f8e (comit final)
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="status">Status Binaan</label>
                            </div>
                            <div class="col-md-8 form-group">
<<<<<<< HEAD
                                <input disabled type="text" id="status" class="form-control " name="status" placeholder="Status Binaan" value="Aktif">
=======
                                <input disabled type="text" id="status" class="form-control" name="status" placeholder="Status Binaan" value="<?= $umkm_profile ? ucfirst($umkm_profile['status_binaan']) : 'Pending' ?>">
>>>>>>> 83b8f8e (comit final)
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">
<<<<<<< HEAD
                                    Submit
=======
                                    <?= $umkm_profile ? 'Update Profil' : 'Simpan Profil' ?>
>>>>>>> 83b8f8e (comit final)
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