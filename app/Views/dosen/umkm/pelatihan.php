<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Data Pelatihan UMKM Binaan</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Materi</th>
                        <th>Progres</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pelatihan)): ?>
                        <?php foreach ($pelatihan as $training): ?>
                        <tr>
                            <td><?= esc($training['judul']) ?></td>
                            <td><?= date('d/m/Y', strtotime($training['tanggal'])) ?></td>
                            <td><?= esc($training['lokasi']) ?></td>
                            <td><?= esc($training['materi']) ?></td>
                            <td>
                                <span class="badge bg-<?= $training['status_program'] === 'persiapan' ? 'warning' : ($training['status_program'] === 'berlangsung' ? 'primary' : 'success') ?>">
                                    <?= ucfirst($training['status_program']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data pelatihan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>