<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar Program</h5>
<<<<<<< HEAD
            <a href="<?= base_url(); ?>admin/program/new" class="btn btn-primary">Tambah</a>
=======
            <a href="<?= base_url('admin/program/create') ?>" class="btn btn-primary">Tambah Program</a>
>>>>>>> 83b8f8e (comit final)
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Nama Program</th>
<<<<<<< HEAD
=======
                        <th>Dosen Penanggung Jawab</th>
>>>>>>> 83b8f8e (comit final)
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
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <a href="" class="btn icon btn-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Brand Awareness</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Berlangsung</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <a href="" class="btn icon btn-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Manajemen Rantai Pasok</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Selesai</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <a href="" class="btn icon btn-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
=======
                    <?php if (!empty($programs)): ?>
                        <?php foreach ($programs as $program): ?>
                            <tr>
                                <td><?= esc($program['nama_program']) ?></td>
                                <td><?= esc($program['nama_dosen']) ?></td>
                                <td><?= $program['tanggal_mulai'] ? date('d/m/Y', strtotime($program['tanggal_mulai'])) : '-' ?></td>
                                <td><?= $program['tanggal_selesai'] ? date('d/m/Y', strtotime($program['tanggal_selesai'])) : '-' ?></td>
                                <td>
                                    <?php if ($program['status'] == 'berlangsung'): ?>
                                        <span class="badge bg-primary">Berlangsung</span>
                                    <?php elseif ($program['status'] == 'persiapan'): ?>
                                        <span class="badge bg-warning">Persiapan</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/program/edit/' . $program['program_id']) ?>" class="btn icon btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('admin/program/delete/' . $program['program_id']) ?>" 
                                       class="btn icon btn-danger btn-sm" 
                                       title="Hapus"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus program ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data program</td>
                        </tr>
                    <?php endif; ?>
>>>>>>> 83b8f8e (comit final)
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>