<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Detail Program</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form form-horizontal">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="nama">Nama Program</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <p class="form-control-static" id="nama"><?= esc($program['nama_program']) ?>
                                </p>
                            </div>

                            <div class="col-md-4">
                                <label for="deskripsi">Deskripsi</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <p class="form-control-static" id="deskripsi"><?= esc($program['deskripsi']) ?: 'Tidak ada deskripsi' ?>
                                </p>
                            </div>

                            <div class="col-md-4">
                                <label for="TanggalMulai">Tanggal Mulai</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <p class="form-control-static" id="TanggalMulai"><?= $program['tanggal_mulai'] ? date('d/m/Y', strtotime($program['tanggal_mulai'])) : '-' ?></p>
                            </div>

                            <div class="col-md-4">
                                <label for="TanggalSelesai">Tanggal Selesai</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <p class="form-control-static" id="TanggalSelesai"><?= $program['tanggal_selesai'] ? date('d/m/Y', strtotime($program['tanggal_selesai'])) : '-' ?></p>
                            </div>

                            <div class="col-md-4">
                                <label for="status">Status</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <span class="badge bg-<?= $program['status'] === 'persiapan' ? 'warning' : ($program['status'] === 'berlangsung' ? 'primary' : 'success') ?>">
                                    <?= ucfirst($program['status']) ?>
                                </span>
                            </div>

                            <?php if (isset($program['nama_dosen'])): ?>
                            <div class="col-md-4">
                                <label for="dosen">Dosen Pembimbing</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <p class="form-control-static" id="dosen"><?= esc($program['nama_dosen']) ?></p>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Data Pelatihan Program</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Materi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pelatihan)): ?>
                        <?php foreach ($pelatihan as $training): ?>
                        <tr>
                            <td><?= esc($training['judul']) ?></td>
                            <td><?= $training['tanggal'] ? date('d/m/Y', strtotime($training['tanggal'])) : '-' ?></td>
                            <td><?= esc($training['lokasi']) ?: '-' ?></td>
                            <td><?= esc($training['materi']) ?: '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada data pelatihan untuk program ini</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>