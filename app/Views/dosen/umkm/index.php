<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar UMKM Binaan</h5>
<<<<<<< HEAD
            <a href="<?= base_url(); ?>dosen/umkm/new" class="btn btn-primary">Tambah</a>
=======
            <a href="<?= base_url('dosen/umkm/tambah') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah UMKM Binaan
            </a>
>>>>>>> 83b8f8e (comit final)
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
                        <th>Jenis Usaha</th>
                        <th>Alamat</th>
                        <th>Tahun Berdiri</th>
                        <th>Jumlah Karyawan</th>
                        <th>Tanggal Daftar</th>
                        <th>Jadwal Pelatihan</th>
                    </tr>
                </thead>
                <tbody>
<<<<<<< HEAD
                    <tr>
                        <td>Sate Pak Yanto</td>
                        <td>Kuliner</td>
                        <td>Jl. Menanggal Selatan</td>
                        <td>2022</td>
                        <td>5</td>
                        <td>27/05/2025</td>
                        <td>
                            <a href="<?= base_url(); ?>dosen/umkm/pelatihan" class="btn icon btn-primary"><i class="bi bi-arrow-right"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Luxcrylic</td>
                        <td>Souvenir</td>
                        <td>Jl. Kenjeran Utara</td>
                        <td>2024</td>
                        <td>12</td>
                        <td>27/05/2025</td>
                        <td>
                            <a href="<?= base_url(); ?>dosen/umkm/pelatihan" class="btn icon btn-primary"><i class="bi bi-arrow-right"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Bakso Pak Aan</td>
                        <td>Kuliner</td>
                        <td>Jl. Kedurus</td>
                        <td>2015</td>
                        <td>5</td>
                        <td>27/05/2025</td>
                        <td>
                            <a href="<?= base_url(); ?>dosen/umkm/pelatihan" class="btn icon btn-primary"><i class="bi bi-arrow-right"></i></a>
                        </td>
                    </tr>
=======
                    <?php if (!empty($umkm_list)): ?>
                        <?php foreach ($umkm_list as $umkm): ?>
                            <tr>
                                <td><?= esc($umkm['nama_usaha']) ?></td>
                                <td><?= esc($umkm['jenis_usaha']) ?></td>
                                <td><?= esc($umkm['alamat']) ?></td>
                                <td><?= $umkm['tahun_berdiri'] ?: '-' ?></td>
                                <td><?= $umkm['jumlah_karyawan'] ?: '-' ?></td>
                                <td><?= $umkm['tanggal_daftar'] ? date('d/m/Y', strtotime($umkm['tanggal_daftar'])) : '-' ?></td>
                                <td>
                                    <a href="<?= base_url('dosen/umkm/pelatihan/' . $umkm['umkm_id']) ?>"
                                        class="btn icon btn-primary" title="Jadwal Pelatihan">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada UMKM binaan</td>
                        </tr>
                    <?php endif; ?>
>>>>>>> 83b8f8e (comit final)
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>