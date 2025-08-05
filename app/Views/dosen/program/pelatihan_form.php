<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card col-md-8">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title"><?= isset($pelatihan) ? 'Edit' : 'Tambah' ?> Pelatihan</h5>
            <a href="<?= base_url('dosen/program/detail/' . $program_id) ?>" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <form action="<?= isset($pelatihan)
                                ? base_url('dosen/program/' . $program_id . '/pelatihan/edit/' . $pelatihan['pelatihan_id'])
                                : base_url('dosen/program/' . $program_id . '/pelatihan/tambah') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group mb-3">
                    <label for="judul">Judul Pelatihan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul"
                        value="<?= old('judul', isset($pelatihan) ? esc($pelatihan['judul']) : '') ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal"
                        value="<?= old('tanggal', isset($pelatihan) ? $pelatihan['tanggal'] : '') ?>">
                </div>
                <div class="form-group mb-3">
                    <label for="lokasi">Lokasi</label>
                    <input type="text" class="form-control" id="lokasi" name="lokasi"
                        value="<?= old('lokasi', isset($pelatihan) ? esc($pelatihan['lokasi']) : '') ?>">
                </div>
                <div class="form-group mb-3">
                    <label for="materi">Materi</label>
                    <textarea class="form-control" id="materi" name="materi" rows="3"><?= old('materi', isset($pelatihan) ? esc($pelatihan['materi']) : '') ?></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> <?= isset($pelatihan) ? 'Update' : 'Simpan' ?>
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