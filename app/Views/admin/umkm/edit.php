<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Edit UMKM</h5>
            <a href="<?= base_url('admin/umkm') ?>" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/umkm/update/' . $umkm['umkm_id']) ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group mb-3">
                    <label for="pemilik_id">Pemilik UMKM <span class="text-danger">*</span></label>
                    <select class="form-select" id="pemilik_id" name="pemilik_id" required>
                        <option value="">Pilih Pemilik UMKM</option>
                        <?php foreach ($umkm_users as $user): ?>
                            <option value="<?= $user['user_id'] ?>" 
                                <?= (old('pemilik_id', $umkm['pemilik_id']) == $user['user_id']) ? 'selected' : '' ?>>
                                <?= esc($user['nama']) ?> (<?= esc($user['username']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="nama_usaha">Nama Usaha <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_usaha" name="nama_usaha" 
                           value="<?= old('nama_usaha', esc($umkm['nama_usaha'])) ?>" required>
                </div>

                <div class="form-group mb-3">
                    <label for="jenis_usaha">Jenis Usaha</label>
                    <input type="text" class="form-control" id="jenis_usaha" name="jenis_usaha" 
                           value="<?= old('jenis_usaha', esc($umkm['jenis_usaha'])) ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="alamat">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= old('alamat', esc($umkm['alamat'])) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="tahun_berdiri">Tahun Berdiri</label>
                            <input type="number" class="form-control" id="tahun_berdiri" name="tahun_berdiri" 
                                   value="<?= old('tahun_berdiri', $umkm['tahun_berdiri']) ?>" min="1900" max="2030">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="jumlah_karyawan">Jumlah Karyawan</label>
                            <input type="number" class="form-control" id="jumlah_karyawan" name="jumlah_karyawan" 
                                   value="<?= old('jumlah_karyawan', $umkm['jumlah_karyawan']) ?>" min="0">
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="status_binaan">Status Binaan</label>
                    <select class="form-select" id="status_binaan" name="status_binaan">
                        <option value="pending" <?= old('status_binaan', $umkm['status_binaan']) == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="aktif" <?= old('status_binaan', $umkm['status_binaan']) == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="perbaikan" <?= old('status_binaan', $umkm['status_binaan']) == 'perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>