<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes
$routes->get('/', 'Home::index');
$routes->get('about', 'About::index');
$routes->get('contact', 'Contact::index');
$routes->post('contact/send', 'Contact::send');
$routes->get('diagnosis', 'Diagnosis::index');
$routes->post('diagnosis/proses', 'Diagnosis::proses');
$routes->get('gejala', 'Gejala::index');
$routes->get('hasil-diagnosis', 'Diagnosis::hasil');

// API Routes
$routes->group('api', ['filter' => 'cors'], function($routes) {
    $routes->get('stats', 'Home::apiStats');
    $routes->get('gejala', 'Gejala::apiGejala');
    $routes->get('gejala/search', 'Gejala::apiSearch');
    $routes->get('diagnosis', 'Diagnosis::apiRiwayat');
    $routes->get('diagnosis/(:num)', 'Diagnosis::apiDetail/$1');
    $routes->get('basis-pengetahuan', 'BasisPengetahuan::apiBasisPengetahuan');
});

// Login routes TANPA auth filter
$routes->get('admin/login', 'Admin::login', ['filter' => 'noauth']);
$routes->post('admin/processLogin', 'Admin::processLogin', ['filter' => 'noauth']);
$routes->get('admin/logout', 'Admin::logout');
$routes->post('admin/logout', 'Admin::logout');

// Admin routes - DENGAN FILTER AUTH
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    // Protected admin routes (auth required)
    $routes->get('dashboard', 'Admin::dashboard');
    
    // Profile Team
    $routes->get('profile', 'Admin::profile');
    
    // Gejala Management
    $routes->get('gejala', 'Admin::gejala');
    $routes->get('gejala/tambah', 'Admin::tambahGejala');
    $routes->post('gejala/tambah', 'Admin::tambahGejala');
    $routes->get('gejala/edit/(:num)', 'Admin::editGejala/$1');
    $routes->post('gejala/edit/(:num)', 'Admin::editGejala/$1');
    $routes->get('gejala/hapus/(:num)', 'Admin::hapusGejala/$1');
    
    // Penyakit Management
    $routes->get('penyakit', 'Admin::penyakit');
    $routes->get('penyakit/tambah', 'Admin::tambahPenyakit');
    $routes->post('penyakit/tambah', 'Admin::tambahPenyakit');
    $routes->get('penyakit/detail/(:num)', 'Admin::detailPenyakit/$1');
    $routes->get('penyakit/edit/(:num)', 'Admin::editPenyakit/$1');
    $routes->post('penyakit/edit/(:num)', 'Admin::editPenyakit/$1');
    $routes->get('penyakit/hapus/(:num)', 'Admin::hapusPenyakit/$1');
    
    // Basis Pengetahuan Management
    $routes->get('basis-pengetahuan', 'BasisPengetahuan::index');
    $routes->get('basis-pengetahuan/tambah', 'BasisPengetahuan::tambah');
    $routes->post('basis-pengetahuan/tambah', 'BasisPengetahuan::tambah');
    $routes->get('basis-pengetahuan/edit/(:num)', 'BasisPengetahuan::edit/$1');
    $routes->post('basis-pengetahuan/edit/(:num)', 'BasisPengetahuan::edit/$1');
    $routes->get('basis-pengetahuan/hapus/(:num)', 'BasisPengetahuan::hapus/$1');
    
    // Users Management
    $routes->get('users', 'Users::index');
    $routes->get('users/tambah', 'Users::tambah');
    $routes->post('users/tambah', 'Users::tambah');
    $routes->get('users/edit/(:num)', 'Users::edit/$1');
    $routes->post('users/edit/(:num)', 'Users::edit/$1');
    $routes->get('users/hapus/(:num)', 'Users::hapus/$1');
    $routes->get('users/profile', 'Users::profile');
    $routes->post('users/profile', 'Users::profile');
    
    // Riwayat Diagnosis
    $routes->get('riwayat', 'Admin::riwayat');
    $routes->get('riwayat/(:num)', 'Admin::detailDiagnosis/$1');
    $routes->get('riwayat/hapus/(:num)', 'Admin::hapusDiagnosis/$1');
    
    // Backup & System
    $routes->get('backup', 'Admin::backup');
    $routes->get('export/(:any)', 'Admin::exportData/$1');
    $routes->post('import', 'Admin::importData');
    $routes->get('system-info', 'Admin::systemInfo');
    $routes->get('clear-cache', 'Admin::clearCache');
});

// 404 Error page
$routes->set404Override(function() {
    return view('errors/404');
});