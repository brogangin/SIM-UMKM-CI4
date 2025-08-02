<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar Program</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Nama Program</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($programs)): ?>
                        <?php foreach ($programs as $program): ?>
                        <tr>
                            <td><?= esc($program['nama_program']) ?></td>
                            <td><?= $program['tanggal_mulai'] ? date('d/m/Y', strtotime($program['tanggal_mulai'])) : '-' ?></td>
                            <td><?= $program['tanggal_selesai'] ? date('d/m/Y', strtotime($program['tanggal_selesai'])) : '-' ?></td>
                            <td>
                                <span class="badge bg-<?= $program['status'] === 'persiapan' ? 'warning' : ($program['status'] === 'berlangsung' ? 'primary' : 'success') ?>">
                                    <?= ucfirst($program['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url(); ?>umkm/program/detail/<?= $program['program_id'] ?>" class="btn icon btn-info"><i class="bi bi-arrow-right"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada program binaan tersedia</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>