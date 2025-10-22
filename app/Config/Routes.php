<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ===============================
// 🏠 HALAMAN UTAMA
// ===============================
$routes->get('/', 'Pages::index');
$routes->get('/home', 'Home::index');

// ===============================
// 🌾 ROUTE BARANG / PENJUALAN TANI
// ===============================

// Halaman daftar barang
$routes->get('/barang', 'Barang::index');

// ===============================
// 🔍 DETAIL & PESAN BARANG
// ===============================
$routes->get('/barang/detail/(:segment)', 'Barang::detailNama/$1');
$routes->get('/barang/pesan/(:any)', 'Barang::pesan/$1');
$routes->post('/barang/simpanPesanan', 'Barang::simpanPesanan');

// ===============================
// ✏️ CRUD (Create, Read, Update, Delete)
// ===============================

// ➕ Tambah data
$routes->get('/barang/tambah', 'Barang::tambah');
$routes->post('/barang/simpan', 'Barang::simpan');

// ✏️ Edit data
$routes->get('/barang/edit/(:num)', 'Barang::edit/$1');
$routes->post('/barang/update/(:num)', 'Barang::update/$1');

// 🗑️ Hapus data
// Gunakan (:num) agar wajib ada ID dan tidak error "Deletes are not allowed..."
$routes->get('/barang/hapus/(:num)', 'Barang::hapus/$1');

// ===============================
// 🔁 ALIAS OPSIONAL
// ===============================
// Tambahan alias untuk URL huruf besar (jaga-jaga dari pengetikan manual)
$routes->get('/Barang', 'Barang::index');

// ===============================
// ⚙️ DEFAULT CONTROLLER (optional)
// ===============================
// $routes->setDefaultController('Pages');
// $routes->setDefaultMethod('index');
// $routes->setTranslateURIDashes(false);
// $routes->set404Override();
// $routes->setAutoRoute(false);

