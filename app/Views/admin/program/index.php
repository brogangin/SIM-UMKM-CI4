<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar Program</h5>
            <a href="<?= base_url(); ?>admin/program/new" class="btn btn-primary">Tambah</a>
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
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>