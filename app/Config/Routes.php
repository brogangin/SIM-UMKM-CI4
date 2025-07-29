<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/produk/(:alpha)', 'Produk::detail_merek/$1', ['as' => 'detailproduk']);
$routes->get('/produk/(:alpha)/(:alpha)', 'Produk::detail_model/$1/$2');
$routes->get('/produk/(:alpha)/(:alpha)/(:alphanum)', 'Produk::detail_seri/$1/$2/$3');

$routes->get("/admin/dashboard", "Dashboard::admin");
$routes->get("/admin/users", "Users::index");
$routes->get("/admin/umkm", "Umkm::index");
$routes->get("/admin/program", "Program::index");

$routes->get("/dosen/dashboard", "Dashboard::dosen");
$routes->get("/dosen/program", "ProgramBinaan::index");
$routes->get("/dosen/program/detail", "ProgramBinaan::detail");
$routes->get("/dosen/umkm", "UmkmBinaan::index");
$routes->get("/dosen/umkm/pelatihan", "UmkmBinaan::pelatihan");

$routes->get("/umkm/dashboard", "Dashboard::umkm");
$routes->get("/umkm/profil-umkm", "ProfilUmkm::index");
$routes->get("/umkm/program", "ProgramUmkm::index");
$routes->get("/umkm/program/detail", "ProgramUmkm::detail");
$routes->get("/umkm/program/pelatihan", "PelatihanUmkm::index");

$routes->get("/akun/profil", "Profil::index");
$routes->get("/akun/logout", "Autentikasi::logout");
