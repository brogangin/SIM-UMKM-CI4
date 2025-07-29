<?= $this->extend("template/index"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data Profil User</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form form-horizontal" action="" method="post" enctype="multipart/form-data">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="username">Username</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="username" class="form-control " name="username" placeholder="Username" value="Kelompok11">
                                <div class=" invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="nama">Nama</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="text" id="nama" class="form-control " name="nama" placeholder="Nama" value="Kelompok11">
                                <div class=" invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="email">Email</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="email" id="email" class="form-control " name="email" placeholder="email" value="Kelompok11@gmail.com">
                                <div class=" invalid-feedback">
                                    <i class="bx bx-radio-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="telp">No Telp</label>
                            </div>
                            <div class="col-md-8 form-group">
                                <input type="number" id="telp" class="form-control " name="telp" placeholder="No Telp" value="628123456789">
                                <div class=" invalid-feedback">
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