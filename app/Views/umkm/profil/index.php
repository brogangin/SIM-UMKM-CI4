<?= $this->extend("template/index"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Form Ubah Data</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form form-horizontal" action="/dokumen/edit/01" method="post" enctype="multipart/form-data">
                    <div class="form-body">
                        <div class="row">

                            <div class="col-md-4">
                                <label for="nama">Nama Usaha</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="nama" class="form-control " name="nama" placeholder="Nama Usaha" value="">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="jenis">Jenis Usaha</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="jenis" class="form-control " name="jenis" placeholder="Jenis Usaha" value="">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="alamat">Alamat</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="alamat" class="form-control " name="alamat" placeholder="Alamat" value="">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="tahun">Tahun Berdiri</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="number" id="tahun" class="form-control " name="tahun" placeholder="Tahun Berdiri" value="" max="2025">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="karyawan">Jumlah Karyawan</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="number" id="karyawan" class="form-control " name="karyawan" placeholder="Jumlah Karyawan" value="" min="1">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="status">Status Binaan</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input disabled type="text" id="status" class="form-control " name="status" placeholder="Status Binaan" value="Aktif">
                                <div class="invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-1 mb-1">
                                    Submit
                                </button>
                                <button type="reset" class="btn btn-light-secondary me-1 mb-1">
                                    Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>