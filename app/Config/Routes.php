<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Authentication routes
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/auth/authenticate', 'Auth::authenticate');
$routes->get('/logout', 'Auth::logout');

// Development only - registration routes
$routes->get('/auth/register', 'Auth::register');
$routes->post('/auth/create-account', 'Auth::createAccount');

// Database test route (development only)
$routes->get('/db-test', 'DbTest::index');
$routes->get('/dashboard-debug', 'DashboardDebug::admin');
$routes->get('/dosen-debug', 'DosenDebug::test');
$routes->get('/model-test', 'ModelTest::testModels');
$routes->get('/produk/(:alpha)', 'Produk::detail_merek/$1', ['as' => 'detailproduk']);
$routes->get('/produk/(:alpha)/(:alpha)', 'Produk::detail_model/$1/$2');
$routes->get('/produk/(:alpha)/(:alpha)/(:alphanum)', 'Produk::detail_seri/$1/$2/$3');

$routes->get("/admin/dashboard", "Dashboard::admin");

// Users CRUD routes
$routes->get("/admin/users", "Users::index");
$routes->get("/admin/users/create", "Users::create");
$routes->post("/admin/users/store", "Users::store");
$routes->get("/admin/users/edit/(:num)", "Users::edit/$1");
$routes->post("/admin/users/update/(:num)", "Users::update/$1");
$routes->get("/admin/users/delete/(:num)", "Users::delete/$1");

// UMKM CRUD routes
$routes->get("/admin/umkm", "Umkm::index");
$routes->get("/admin/umkm/create", "Umkm::create");
$routes->post("/admin/umkm/store", "Umkm::store");
$routes->get("/admin/umkm/edit/(:num)", "Umkm::edit/$1");
$routes->post("/admin/umkm/update/(:num)", "Umkm::update/$1");
$routes->get("/admin/umkm/delete/(:num)", "Umkm::delete/$1");
$routes->post("/admin/umkm/update-status/(:num)", "Umkm::updateStatus/$1");

// Program CRUD routes
$routes->get("/admin/program", "Program::index");
$routes->get("/admin/program/create", "Program::create");
$routes->post("/admin/program/store", "Program::store");
$routes->get("/admin/program/edit/(:num)", "Program::edit/$1");
$routes->post("/admin/program/update/(:num)", "Program::update/$1");
$routes->get("/admin/program/delete/(:num)", "Program::delete/$1");
$routes->post("/admin/program/update-status/(:num)", "Program::updateStatus/$1");

$routes->get("/dosen/dashboard", "Dashboard::dosen");
$routes->get("/dosen/program", "ProgramBinaan::index");
$routes->get("/dosen/program/detail", "ProgramBinaan::detail");
$routes->get('/dosen/program/(:num)/pelatihan/tambah', 'ProgramBinaan::pelatihanTambah/$1');
$routes->post('/dosen/program/(:num)/pelatihan/tambah', 'ProgramBinaan::pelatihanSimpan/$1');
$routes->get('/dosen/program/(:num)/pelatihan/edit/(:num)', 'ProgramBinaan::pelatihanEdit/$1/$2');
$routes->post('/dosen/program/(:num)/pelatihan/edit/(:num)', 'ProgramBinaan::pelatihanUpdate/$1/$2');
$routes->post('/dosen/program/(:num)/pelatihan/hapus/(:num)', 'ProgramBinaan::pelatihanHapus/$1/$2');
$routes->get("/dosen/umkm", "UmkmBinaan::index");
$routes->get("/dosen/umkm/pelatihan", "UmkmBinaan::pelatihan");
$routes->get('dosen/umkm/tambah', 'UmkmBinaan::tambah');
$routes->post('dosen/umkm/simpan-tautan', 'UmkmBinaan::simpanTautan');
$routes->get('dosen/umkm/progres/(:num)/(:num)', 'UmkmBinaan::progres/$1/$2');
$routes->post('dosen/umkm/progres/(:num)/(:num)', 'UmkmBinaan::simpanProgres/$1/$2');
$routes->get('dosen/umkm/kehadiran/(:num)/(:num)', 'UmkmBinaan::kehadiran/$1/$2');
$routes->post('dosen/umkm/kehadiran/(:num)/(:num)', 'UmkmBinaan::simpanKehadiran/$1/$2');


$routes->get("/umkm/dashboard", "Dashboard::umkm");
$routes->get("/umkm/profil-umkm", "ProfilUmkm::index");
$routes->post("/umkm/profil-umkm/store", "ProfilUmkm::store");
$routes->post("/umkm/profil-umkm/update/(:num)", "ProfilUmkm::update/$1");
$routes->get("/umkm/program", "ProgramUmkm::index");
$routes->get("/umkm/program/detail/(:num)", "ProgramUmkm::detail/$1");
$routes->get("/umkm/program/pelatihan", "PelatihanUmkm::index");

// Dosen routes with parameters
$routes->get("/dosen/program/detail/(:num)", "ProgramBinaan::detail/$1");
$routes->get("/dosen/umkm/pelatihan/(:num)", "UmkmBinaan::pelatihan/$1");

$routes->get("/akun/profil", "Profil::index");
$routes->post("/akun/profil/update", "Profil::update");
$routes->get("/akun/logout", "Auth::logout");
