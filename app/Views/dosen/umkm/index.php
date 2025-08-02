<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar UMKM Binaan</h5>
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
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>