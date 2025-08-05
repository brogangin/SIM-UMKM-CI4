<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card col-md-8">
        <div class="card-header">
            <h5 class="card-title">Checklist Kehadiran</h5>
            <a href="<?= base_url('dosen/umkm/pelatihan/' . $umkm['umkm_id']) ?>" class="btn btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            <form action="<?= base_url('dosen/umkm/kehadiran/' . $umkm['umkm_id'] . '/' . $pelatihan['pelatihan_id']) ?>" method="post">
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
                    <label for="status_hadir">Status Kehadiran</label>
                    <select class="form-select" name="status_hadir" id="status_hadir" required>
                        <option value="0" <?= isset($kehadiran) && $kehadiran['status_hadir'] == 0 ? 'selected' : '' ?>>Belum diisi</option>
                        <option value="1" <?= isset($kehadiran) && $kehadiran['status_hadir'] == 1 ? 'selected' : '' ?>>Hadir</option>
                        <option value="2" <?= isset($kehadiran) && $kehadiran['status_hadir'] == 2 ? 'selected' : '' ?>>Tidak Hadir</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Kehadiran</button>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection(); ?>