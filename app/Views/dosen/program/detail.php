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
                                <p class="form-control-static" id="nama">Brand Awareness
                                </p>
                            </div>

                            <div class="col-md-4">
                                <label for="deskripsi">Deskripsi</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <p class="form-control-static" id="deskripsi">Program Binaan UMKM yang berfokus pada pelatihan para pemilik usaha untuk membangun branding usaha meraka
                                </p>
                            </div>

                            <div class="col-md-4">
                                <label for="TanggalMulai">Tanggal Mulai</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <p class="form-control-static" id="TanggalMulai">25/07/2025</p>
                            </div>

                            <div class="col-md-4">
                                <label for="TanggalSelesai">Tanggal Selesai</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <p class="form-control-static" id="TanggalSelesai">31/07/2025</p>
                            </div>

                            <div class="col-md-4">
                                <label for="status">Status</label>
                            </div>
                            <div class="col-md-8 form-group">Berlangsung
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Data Pelatihan Program</h5>
<<<<<<< HEAD
            <a href="<?= base_url(); ?>admin/program/new" class="btn btn-primary">Tambah</a>
=======
            <a href="<?= base_url('dosen/program/' . $program['program_id'] . '/pelatihan/tambah') ?>" class="btn btn-primary">Tambah</a>
>>>>>>> 83b8f8e (comit final)
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Materi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
<<<<<<< HEAD
                    <tr>
                        <td>Pelatihan presentasi kepada calon konsumen</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Persiapan</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <a href="" class="btn icon btn-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Membangun Brand Image</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Berlangsung</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <a href="" class="btn icon btn-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Pemilihan Target Pasar</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Selesai</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                            <a href="" class="btn icon btn-danger"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
=======
                    <?php if (!empty($pelatihans)): ?>
                        <?php foreach ($pelatihans as $pelatihan): ?>
                            <tr>
                                <td><?= esc($pelatihan['judul']) ?></td>
                                <td><?= date('d/m/Y', strtotime($pelatihan['tanggal'])) ?></td>
                                <td><?= esc($pelatihan['lokasi']) ?></td>
                                <td><?= esc($pelatihan['materi']) ?></td>
                                <td>
                                    <a href="<?= base_url('dosen/program/' . $program['program_id'] . '/pelatihan/edit/' . $pelatihan['pelatihan_id']) ?>" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                                    <form action="<?= base_url('dosen/program/' . $program['program_id'] . '/pelatihan/hapus/' . $pelatihan['pelatihan_id']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pelatihan ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn icon btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Belum ada pelatihan</td>
                        </tr>
                    <?php endif ?>
>>>>>>> 83b8f8e (comit final)
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>