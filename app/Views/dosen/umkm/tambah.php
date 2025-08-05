<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card col-md-8">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Tambah UMKM Binaan</h5>
            <a href="<?= base_url('dosen/umkm') ?>" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <form action="<?= base_url('dosen/umkm/simpan-tautan') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group mb-3">
                    <label for="umkm_id">Pilih UMKM <span class="text-danger">*</span></label>
                    <select class="form-select" id="umkm_id" name="umkm_id" required>
                        <option value="">Pilih UMKM</option>
                        <?php foreach ($umkm_list as $umkm): ?>
                            <option value="<?= $umkm['umkm_id'] ?>">
                                <?= esc($umkm['nama_usaha']) ?> (<?= esc($umkm['jenis_usaha']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label for="program_id">Pilih Program Binaan <span class="text-danger">*</span></label>
                    <select class="form-select" id="program_id" name="program_id" required>
                        <option value="">Pilih Program</option>
                        <?php foreach ($program_list as $program): ?>
                            <option value="<?= $program['program_id'] ?>">
                                <?= esc($program['nama_program']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Tautkan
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