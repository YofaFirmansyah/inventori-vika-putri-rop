<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('login', 'Auth::login');
$routes->post('auth/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');
$routes->get('test-email', 'TestEmail::index');
$routes->get('test-wa', 'TestWa::index');

// Public route — no auth required
$routes->post('help/submit', 'Help::submit');

// Supplier Registration (Public)
$routes->get('register/supplier', 'Auth::registerSupplier');
$routes->post('register/supplier/process', 'Auth::processRegisterSupplier');

$routes->group('', ['filter' => ['auth', 'role']], static function ($routes) {
    $routes->get('/', 'Home::index');
    $routes->get('dashboard', 'Home::index');
    $routes->get('bahanbaku', 'BahanBaku::index');
    $routes->post('bahanbaku/store', 'BahanBaku::store');
    $routes->post('bahanbaku/update/(:num)', 'BahanBaku::update/$1');
    $routes->get('bahanbaku/delete/(:num)', 'BahanBaku::delete/$1');
    $routes->get('supplier', 'Supplier::index');
    $routes->post('supplier/store', 'Supplier::store');
    $routes->post('supplier/update/(:num)', 'Supplier::update/$1');
    $routes->get('supplier/delete/(:num)', 'Supplier::delete/$1');
    $routes->get('stokmasuk', 'StokMasuk::index');
    $routes->get('stokmasuk/create', 'StokMasuk::create');
    $routes->post('stokmasuk/store', 'StokMasuk::store');
    $routes->get('stokmasuk/show/(:num)', 'StokMasuk::show/$1');
    $routes->get('stokkeluar', 'StokKeluar::index');
    $routes->get('stokkeluar/create', 'StokKeluar::create');
    $routes->post('stokkeluar/store', 'StokKeluar::store');
    $routes->get('stokkeluar/show/(:num)', 'StokKeluar::show/$1');
    $routes->get('laporan/stok', 'Laporan::stok');
    $routes->get('laporan/transaksi', 'Laporan::transaksi');
    $routes->get('laporan/cetak/stok', 'Laporan::cetakStok');
    $routes->get('laporan/cetak/pemakaian', 'Laporan::cetakPemakaian');
    $routes->get('laporan/cetak/pembelian', 'Laporan::cetakPembelian');
    $routes->get('laporan/excel/stok', 'Laporan::excelStok');
    $routes->get('laporan/excel/pemakaian', 'Laporan::excelPemakaian');
    $routes->get('laporan/excel/pembelian', 'Laporan::excelPembelian');
    $routes->get('log', 'Laporan::aktivitas');
    $routes->get('pengaturan/notifikasi', 'Pengaturan::notifikasi');
    $routes->post('pengaturan/notifikasi/save', 'Pengaturan::saveNotifikasi');

    // Profile (All Roles)
    $routes->get('profile', 'Profile::index');
    $routes->post('profile/update', 'Profile::update');

    // User Management — admin_gudang only (enforced by RoleFilter)
    $routes->get('users', 'UserController::index');
    $routes->post('users/update/(:num)', 'UserController::update/$1');
    $routes->get('users/delete/(:num)', 'UserController::delete/$1');

    // Inbox Bantuan — admin_gudang only (enforced by RoleFilter)
    $routes->get('inbox', 'InboxBantuan::index');
    $routes->post('inbox/markread/(:num)', 'InboxBantuan::markRead/$1');

    // Purchase Order (Admin)
    $routes->get('purchaseorder', 'PurchaseOrder::index');
    $routes->post('purchaseorder/store', 'PurchaseOrder::store');
    $routes->get('purchaseorder/show/(:num)', 'PurchaseOrder::show/$1');
    $routes->get('purchaseorder/wa/(:num)', 'PurchaseOrder::waRedirect/$1');
    $routes->get('purchaseorder/selesai/(:num)', 'PurchaseOrder::markSelesai/$1');
    $routes->get('purchaseorder/markSelesai/(:num)', 'PurchaseOrder::markSelesai/$1');

    // Supplier Portal
    $routes->get('supplier-portal/dashboard', 'SupplierPortal::dashboard');
    $routes->get('supplier-portal/po', 'SupplierPortal::poList');
    $routes->get('supplier-portal/po/(:num)', 'SupplierPortal::poDetail/$1');
    $routes->get('supplier-portal/po/detail/(:num)', 'SupplierPortal::poDetail/$1');
    $routes->post('supplier-portal/po/update-status/(:num)', 'SupplierPortal::updateStatus/$1');
    $routes->get('supplier-portal/history', 'SupplierPortal::history');
    $routes->get('supplier-portal/cetak/(:num)', 'SupplierPortal::cetakPO/$1');
    $routes->get('supplier-portal/pdf/(:num)', 'SupplierPortal::downloadPDF/$1');

    // Admin: Verify Supplier Account
    $routes->post('users/verify/(:num)', 'UserController::verify/$1');
});
