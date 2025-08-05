<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card col-md-8">
        <div class="card-header">
            <h5 class="card-title">Input Progres Pelatihan</h5>
            <a href="<?= base_url('dosen/umkm/pelatihan/' . $umkm['umkm_id']) ?>" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            <form action="<?= base_url('dosen/umkm/progres/' . $umkm['umkm_id'] . '/' . $pelatihan['pelatihan_id']) ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label>Nama UMKM</label>
                    <input type="text" class="form-control" value="<?= esc($umkm['nama_usaha']) ?>" readonly>
                </div>
                <div class="mb-3">
                    <label>Judul Pelatihan</label>
                    <input type="text" class="form-control" value="<?= esc($pelatihan['judul']) ?>" readonly>
                </div>
                <div class="mb-3">
                    <label for="nilai">Nilai (0-100)</label>
                    <input type="number" class="form-control" name="nilai" id="nilai" min="0" max="100" required value="<?= isset($progres['nilai']) ? esc($progres['nilai']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label for="catatan">Catatan</label>
                    <textarea class="form-control" name="catatan" id="catatan" rows="3"><?= isset($progres['catatan']) ? esc($progres['catatan']) : '' ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Progres</button>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection(); ?>