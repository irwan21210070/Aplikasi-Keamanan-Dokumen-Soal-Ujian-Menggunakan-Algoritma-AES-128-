<?php
// ========== Routes.php ==========
// Path: app/Config/Routes.php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Authentication Routes
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

// Dashboard & Protected Routes
$routes->group('', ['filter' => 'auth'], function ($routes) {

    $routes->get('dashboard', 'DashboardController::index');

    // PROFILE
    $routes->group('', ['filter' => 'auth'], function ($routes) {
        $routes->get('profile', 'Profile::index');
        $routes->post('profile/update', 'Profile::update');
    });




    $routes->get('/search', 'SearchController::index');

    // Dokumen Routes
    $routes->group('dokumen', function ($routes) {
        $routes->get('/', 'DokumenController::index');
        $routes->get('upload', 'DokumenController::upload');
        $routes->post('doUpload', 'DokumenController::doUpload');
        $routes->get('dekripsi/(:num)', 'DokumenController::dekripsi/$1');
        $routes->get('dekripsi', 'DokumenController::dekripsi');
        $routes->post('doDekripsi/(:num)', 'DokumenController::doDekripsi/$1');
        $routes->get('delete/(:num)', 'DokumenController::delete/$1');
        $routes->get('download-file/(:num)', 'DokumenController::downloadFile/$1');
        $routes->get('download-encrypted/(:num)', 'DokumenController::downloadEncrypted/$1');
    });

    // User Management Routes (Admin only)
    $routes->group('users', ['filter' => 'admin'], function ($routes) {
        $routes->get('/', 'UserController::index');
        $routes->get('create', 'UserController::create');
        $routes->post('store', 'UserController::store');
        $routes->get('edit/(:num)', 'UserController::edit/$1');
        $routes->post('update/(:num)', 'UserController::update/$1');
        $routes->get('delete/(:num)', 'UserController::delete/$1');
        $routes->get('toggle-status/(:num)', 'UserController::toggleStatus/$1');
    });

    // Admin Kelas
    $routes->group('admin', ['filter' => 'authAdmin'], function ($routes) {
        $routes->get('kelas', 'Admin\Kelas::index');
        $routes->get('kelas/add', 'Admin\Kelas::add');
        $routes->post('kelas/save', 'Admin\Kelas::save');
        $routes->get('kelas/edit/(:num)', 'Admin\Kelas::edit/$1');
        $routes->post('kelas/update/(:num)', 'Admin\Kelas::update/$1');
        $routes->get('kelas/delete/(:num)', 'Admin\Kelas::delete/$1');

        $routes->get('mapel', 'Admin\Mapel::index');
        $routes->get('mapel/add', 'Admin\Mapel::add');
        $routes->post('mapel/save', 'Admin\Mapel::save');
        $routes->get('mapel/edit/(:num)', 'Admin\Mapel::edit/$1');
        $routes->post('mapel/update/(:num)', 'Admin\Mapel::update/$1');
        $routes->get('mapel/delete/(:num)', 'Admin\Mapel::delete/$1');

        $routes->get('guru', 'Admin\Guru::index');
        $routes->get('guru/add', 'Admin\Guru::add');
        $routes->post('guru/save', 'Admin\Guru::save');
        $routes->get('guru/edit/(:num)', 'Admin\Guru::edit/$1');
        $routes->post('guru/update/(:num)', 'Admin\Guru::update/$1');
        $routes->get('guru/delete/(:num)', 'Admin\Guru::delete/$1');
    });

    // Backup Routes (Admin only)
    $routes->group('backup', ['filter' => 'admin'], function ($routes) {
        $routes->get('/', 'BackupController::index');
        $routes->get('create', 'BackupController::create');
        $routes->get('download/(:any)', 'BackupController::download/$1');
        $routes->get('delete/(:any)', 'BackupController::delete/$1');
    });

    // Log Routes
    $routes->get('logs', 'LogController::index');
    $routes->post('logs/delete_by_user', 'LogController::delete_by_user');
    $routes->get('logs/detail/(:num)', 'LogController::detail/$1');
    $routes->get('logs/export', 'LogController::export');
});
