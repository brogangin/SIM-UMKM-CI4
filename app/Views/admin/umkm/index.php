<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Tabel Daftar UMKM</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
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
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>