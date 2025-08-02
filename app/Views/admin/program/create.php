<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Tambah Program</h5>
            <a href="<?= base_url('admin/program') ?>" class="btn btn-secondary">Kembali</a>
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

            <form action="<?= base_url('admin/program/store') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group mb-3">
                    <label for="nama_program">Nama Program <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_program" name="nama_program" 
                           value="<?= old('nama_program') ?>" required>
                </div>

                <div class="form-group mb-3">
                    <label for="dosen_id">Dosen Pembimbing <span class="text-danger">*</span></label>
                    <select class="form-select" id="dosen_id" name="dosen_id" required>
                        <option value="">Pilih Dosen Pembimbing</option>
                        <?php foreach ($dosen_list as $dosen): ?>
                            <option value="<?= $dosen['user_id'] ?>" <?= old('dosen_id') == $dosen['user_id'] ? 'selected' : '' ?>>
                                <?= esc($dosen['nama']) ?> (<?= esc($dosen['username']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?= old('deskripsi') ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="tanggal_mulai">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" 
                                   value="<?= old('tanggal_mulai') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="tanggal_selesai">Tanggal Selesai</label>
                            <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" 
                                   value="<?= old('tanggal_selesai') ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="persiapan" <?= old('status') == 'persiapan' ? 'selected' : '' ?>>Persiapan</option>
                        <option value="berlangsung" <?= old('status') == 'berlangsung' ? 'selected' : '' ?>>Berlangsung</option>
                        <option value="selesai" <?= old('status') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Simpan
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