<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

/*
|--------------------------------------------------------------------------
| ROOT & LOGIN ROUTES
|--------------------------------------------------------------------------
*/

$routes->addRedirect('/', '/home');
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/logout', 'Login::logout');


/*
|--------------------------------------------------------------------------
| USER ROUTES (PUBLIC)
|--------------------------------------------------------------------------
*/

$routes->get('/home', 'Home::index');
$routes->get('/visimisi', 'Home::visimisi');
$routes->get('/edukasi', 'Home::edukasi');
$routes->get('/artikel/(:any)', 'Artikel::detail/$1');
$routes->get('/ppdb', 'Ppdb::index');
$routes->post('/ppdb/simpan', 'Ppdb::simpan');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (PROTECTED)
|--------------------------------------------------------------------------
*/

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/admin', 'Dashboard::index');
    $routes->get('/dashboard', 'Dashboard::index');
    
    // PPDB Admin Routes
    $routes->get('/admin/ppdb', 'PpdbAdmin::index');
    $routes->get('/admin/ppdb/tambah', 'PpdbAdmin::tambah');
    $routes->post('/admin/ppdb/simpan', 'PpdbAdmin::simpan');
    $routes->get('/admin/ppdb/detail/(:num)', 'PpdbAdmin::detail/$1');
    $routes->post('/admin/ppdb/update/(:num)', 'PpdbAdmin::update/$1');
    $routes->get('/admin/ppdb/hapus/(:num)', 'PpdbAdmin::hapus/$1');
    $routes->get('/admin/ppdb/terima/(:num)', 'PpdbAdmin::terima/$1');
    $routes->get('/admin/ppdb/tolak/(:num)', 'PpdbAdmin::tolak/$1');
    
    // Legacy routes (keep for backward compatibility)
    $routes->get('/pendaftaran', 'Ppdb::data');
    $routes->get('/pendaftaran/edit/(:num)', 'Ppdb::edit/$1');
    $routes->post('/pendaftaran/update/(:num)', 'Ppdb::update/$1');
    $routes->get('/pendaftaran/hapus/(:num)', 'Ppdb::hapus/$1');
    $routes->get('/pendaftaran/terima/(:num)', 'Ppdb::terima/$1');
    $routes->get('/pendaftaran/tolak/(:num)', 'Ppdb::tolak/$1');
    
    $routes->get('/admin/visimisi', 'VisimisiAdmin::index');
    $routes->post('/admin/visimisi/simpan', 'VisimisiAdmin::simpan');
    
    $routes->get('/admin/artikel', 'ArtikelAdmin::index');
    $routes->get('/admin/artikel/tambah', 'ArtikelAdmin::tambah');
    $routes->post('/admin/artikel/simpan', 'ArtikelAdmin::simpan');
    $routes->get('/admin/artikel/edit/(:num)', 'ArtikelAdmin::edit/$1');
    $routes->post('/admin/artikel/update/(:num)', 'ArtikelAdmin::update/$1');
    $routes->get('/admin/artikel/hapus/(:num)', 'ArtikelAdmin::hapus/$1');
});