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
<<<<<<< HEAD
                    <tr>
                        <td>Digital Marketing</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Persiapan</td>
                        <td>
                            <a href="<?= base_url(); ?>dosen/program/detail" class="btn icon btn-info"><i class="bi bi-arrow-right"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Brand Awareness</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Berlangsung</td>
                        <td>
                            <a href="<?= base_url(); ?>dosen/program/detail" class="btn icon btn-info"><i class="bi bi-arrow-right"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Manajemen Rantai Pasok</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Selesai</td>
                        <td>
                            <a href="<?= base_url(); ?>dosen/program/detail" class="btn icon btn-info"><i class="bi bi-arrow-right"></i></a>
                        </td>
                    </tr>
=======
                    <?php if (!empty($programs)): ?>
                        <?php foreach ($programs as $program): ?>
                            <tr>
                                <td><?= esc($program['nama_program']) ?></td>
                                <td><?= $program['tanggal_mulai'] ? date('d/m/Y', strtotime($program['tanggal_mulai'])) : '-' ?></td>
                                <td><?= $program['tanggal_selesai'] ? date('d/m/Y', strtotime($program['tanggal_selesai'])) : '-' ?></td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    switch ($program['status']) {
                                        case 'persiapan':
                                            $statusClass = 'badge bg-warning';
                                            break;
                                        case 'berlangsung':
                                            $statusClass = 'badge bg-primary';
                                            break;
                                        case 'selesai':
                                            $statusClass = 'badge bg-success';
                                            break;
                                        default:
                                            $statusClass = 'badge bg-secondary';
                                    }
                                    ?>
                                    <span class="<?= $statusClass ?>"><?= ucfirst(esc($program['status'])) ?></span>
                                </td>
                                <td>
                                    <a href="<?= base_url('dosen/program/detail/' . $program['program_id']) ?>" 
                                       class="btn icon btn-info" title="Detail">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada program binaan</td>
                        </tr>
                    <?php endif; ?>
>>>>>>> 83b8f8e (comit final)
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>