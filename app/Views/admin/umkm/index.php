<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
<<<<<<< HEAD
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar UMKM</h5>
=======
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Tabel Daftar UMKM</h5>
            <a href="<?= base_url('admin/umkm/create') ?>" class="btn btn-primary">Tambah UMKM</a>
>>>>>>> 83b8f8e (comit final)
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
<<<<<<< HEAD
                        <th>Jenis Usaha</th>
                        <th>Alamat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sate Pak Yanto</td>
                        <td>Kuliner</td>
                        <td>Jl. Menanggal Selatan</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-recycle"></i></a>
                            <a href="" class="btn icon btn-success"><i class="bi bi-check"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Luxcrylic</td>
                        <td>Souvenir</td>
                        <td>Jl. Kenjeran Utara</td>
                        <td>Perbaikan</td>
                    </tr>
                    <tr>
                        <td>Bakso Pak Aan</td>
                        <td>Kuliner</td>
                        <td>Jl. Kedurus</td>
                        <td>Aktif</td>
                    </tr>
=======
                        <th>Pemilik</th>
                        <th>Jenis Usaha</th>
                        <th>Alamat</th>
                        <th>Status Binaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($umkm_list)): ?>
                        <?php foreach ($umkm_list as $umkm): ?>
                            <tr>
                                <td><?= esc($umkm['nama_usaha']) ?></td>
                                <td><?= esc($umkm['nama_pemilik']) ?></td>
                                <td><?= esc($umkm['jenis_usaha']) ?></td>
                                <td><?= esc($umkm['alamat']) ?></td>
                                <td>
                                    <?php if ($umkm['status_binaan'] == 'aktif'): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php elseif ($umkm['status_binaan'] == 'pending'): ?>
                                        <span class="badge bg-warning">Pending</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Perbaikan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/umkm/edit/' . $umkm['umkm_id']) ?>" class="btn icon btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('admin/umkm/delete/' . $umkm['umkm_id']) ?>" 
                                       class="btn icon btn-danger btn-sm" 
                                       title="Hapus"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus UMKM ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data UMKM</td>
                        </tr>
                    <?php endif; ?>
>>>>>>> 83b8f8e (comit final)
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>