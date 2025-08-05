<?= $this->extend("template/index"); ?>
<?= $this->section("content"); ?>

<section class="row justify-content-center mt-5">
    <div class="col-12 col-lg-11">
        <div class="row">
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon purple mb-2">
                                    <i class="iconly-boldShow"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Jumlah Program Dibina
                                </h6>
<<<<<<< HEAD
                                <h6 class="font-extrabold mb-0">112.000</h6>
=======
                                <h6 class="font-extrabold mb-0"><?= number_format($total_programs) ?></h6>
>>>>>>> 83b8f8e (comit final)
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon blue mb-2">
                                    <i class="iconly-boldProfile"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Jumlah UMKM Dibina
                                </h6>
<<<<<<< HEAD
                                <h6 class="font-extrabold mb-0">183.000</h6>
=======
                                <h6 class="font-extrabold mb-0"><?= number_format($total_umkm) ?></h6>
>>>>>>> 83b8f8e (comit final)
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon green mb-2">
                                    <i class="iconly-boldAdd-User"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Jumlah Pelatihan
                                </h6>
<<<<<<< HEAD
                                <h6 class="font-extrabold mb-0">80.000</h6>
=======
                                <h6 class="font-extrabold mb-0"><?= number_format($total_pelatihan) ?></h6>
>>>>>>> 83b8f8e (comit final)
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>