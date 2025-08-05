<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
<<<<<<< HEAD
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar Users</h5>
=======
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Tabel Daftar Users</h5>
            <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary">Tambah User</a>
>>>>>>> 83b8f8e (comit final)
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>No Telp</th>
<<<<<<< HEAD
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>bapakadmin</td>
                        <td>Bapak Admin</td>
                        <td>Admin LPPM</td>
                        <td>admin@lppm.unitomo.ac.id</td>
                        <td>628123456790</td>
                        <td>
                            <a href="" class="btn icon btn-danger"><i class="bi bi-x"></i></a>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-recycle"></i></a>
                            <a href="" class="btn icon btn-success"><i class="bi bi-check"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>bapakadmin</td>
                        <td>Bapak Admin</td>
                        <td>Admin LPPM</td>
                        <td>admin@lppm.unitomo.ac.id</td>
                        <td>628123456790</td>
                        <td>Aktif</td>
                    </tr>
                    <tr>
                        <td>bapakadmin</td>
                        <td>Bapak Admin</td>
                        <td>Admin LPPM</td>
                        <td>admin@lppm.unitomo.ac.id</td>
                        <td>628123456790</td>
                        <td>Ditolak</td>
                    </tr>
=======
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= esc($user['username']) ?></td>
                                <td><?= esc($user['nama']) ?></td>
                                <td><?= ucfirst(esc($user['role'])) ?></td>
                                <td><?= esc($user['email']) ?></td>
                                <td><?= esc($user['no_telepon']) ?></td>
                                <td>
                                    <?php if ($user['user_id'] != session()->get('user_id')): ?>
                                        <a href="<?= base_url('admin/users/edit/' . $user['user_id']) ?>" class="btn icon btn-warning" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= base_url('admin/users/delete/' . $user['user_id']) ?>" 
                                           class="btn icon btn-danger" 
                                           title="Hapus"
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="badge bg-info">Akun Anda</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data user</td>
                        </tr>
                    <?php endif; ?>
>>>>>>> 83b8f8e (comit final)
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>