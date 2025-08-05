<?= $this->extend("template/index"); ?>
<?= $this->section("content"); ?>

<<<<<<< HEAD
=======
<?php if (isset($error_message)): ?>
    <div class="alert alert-warning alert-dismissible show fade">
        <div class="alert-body">
            <button class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
            <strong>Note:</strong> <?= $error_message ?>
        </div>
    </div>
<?php endif; ?>

>>>>>>> 83b8f8e (comit final)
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
                                    Jumlah User Terdaftar
                                </h6>
<<<<<<< HEAD
                                <h6 class="font-extrabold mb-0">112.000</h6>
=======
                                <h6 class="font-extrabold mb-0"><?= number_format($total_users) ?></h6>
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
                                    Jumlah Program Binaan
                                </h6>
<<<<<<< HEAD
                                <h6 class="font-extrabold mb-0">183.000</h6>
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
                                <div class="stats-icon green mb-2">
                                    <i class="iconly-boldAdd-User"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Jumlah UMKM
                                </h6>
<<<<<<< HEAD
                                <h6 class="font-extrabold mb-0">80.000</h6>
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
                                <div class="stats-icon red mb-2">
                                    <i class="iconly-boldBookmark"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">
                                    Jumlah Pelatihan
                                </h6>
<<<<<<< HEAD
                                <h6 class="font-extrabold mb-0">112</h6>
=======
                                <h6 class="font-extrabold mb-0"><?= number_format($total_pelatihan) ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Statistics -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Statistik UMKM</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h6 class="text-muted">Aktif</h6>
                                    <h4 class="text-success"><?= $umkm_stats['aktif'] ?></h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h6 class="text-muted">Pending</h6>
                                    <h4 class="text-warning"><?= $umkm_stats['pending'] ?></h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h6 class="text-muted">Perbaikan</h6>
                                    <h4 class="text-danger"><?= $umkm_stats['perbaikan'] ?></h4>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h6 class="text-muted">Rata-rata Karyawan</h6>
                                    <h4 class="text-info"><?= number_format($umkm_stats['rata_rata_karyawan'], 1) ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Statistik Program</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h6 class="text-muted">Persiapan</h6>
                                    <h4 class="text-secondary"><?= $program_stats['persiapan'] ?></h4>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h6 class="text-muted">Berlangsung</h6>
                                    <h4 class="text-primary"><?= $program_stats['berlangsung'] ?></h4>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <h6 class="text-muted">Selesai</h6>
                                    <h4 class="text-success"><?= $program_stats['selesai'] ?></h4>
                                </div>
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