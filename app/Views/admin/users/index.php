<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar Users</h5>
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
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>