<?= $this->extend("template/table"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Data Pelatihan UMKM Binaan</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="table1">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Materi</th>
                        <th>Progres</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pelatihan presentasi kepada calon konsumen</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Persiapan</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Membangun Brand Image</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Berlangsung</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Pemilihan Target Pasar</td>
                        <td>25/07/2025</td>
                        <td>31/07/2025</td>
                        <td>Selesai</td>
                        <td>
                            <a href="" class="btn icon btn-warning"><i class="bi bi-pencil-square"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>