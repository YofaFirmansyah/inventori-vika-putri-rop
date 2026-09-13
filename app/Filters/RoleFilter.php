<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Role-based access control matrix.
     * 
     * 'produksi' → Dashboard (read), Bahan Baku (read), Stok Keluar (create/read)
     * 'pemilik'  → Everything read-only (no store/update/delete)
     * 'admin_gudang' → Full CRUD access (no restrictions)
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $role = session()->get('role');
        $uri  = ltrim(service('uri')->getPath(), '/');
        if (str_starts_with($uri, 'index.php/')) {
            $uri = ltrim(substr($uri, 10), '/');
        }

        // admin_gudang has full access — skip all checks
        if ($role === 'admin_gudang') {
            return;
        }

        // === PRODUKSI ROLE RESTRICTIONS ===
        if ($role === 'produksi') {
            $blocked = [
                // Supplier — fully blocked
                'supplier',
                // Stok Masuk — fully blocked
                'stokmasuk',
                // Laporan — fully blocked
                'laporan',
                // Log — blocked
                'log',
                // Settings — blocked
                'pengaturan',
                // User Management — blocked
                'users',
                // Inbox Bantuan — blocked
                'inbox',
            ];

            foreach ($blocked as $path) {
                if (str_starts_with($uri, $path)) {
                    return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
                }
            }

            // Bahan Baku — read only (block store/update/delete)
            if (str_starts_with($uri, 'bahanbaku/store') ||
                str_starts_with($uri, 'bahanbaku/update') ||
                str_starts_with($uri, 'bahanbaku/delete')) {
                return redirect()->to('/bahanbaku')->with('error', 'Anda hanya memiliki akses baca untuk Bahan Baku.');
            }
        }

        // === PEMILIK ROLE RESTRICTIONS ===
        // Can view everything, but cannot create/update/delete anything
        if ($role === 'pemilik') {
            $writeActions = [
                // Bahan Baku write
                'bahanbaku/store', 'bahanbaku/update', 'bahanbaku/delete',
                // Supplier write
                'supplier/store', 'supplier/update', 'supplier/delete',
                // Stok Masuk write
                'stokmasuk/store',
                // Stok Keluar write
                'stokkeluar/store',
                // Settings write
                'pengaturan/notifikasi/save',
                // User Management — fully blocked for pemilik
                'users/update', 'users/delete',
                // Inbox — blocked for pemilik
                'inbox',
            ];

            foreach ($writeActions as $action) {
                if (str_starts_with($uri, $action)) {
                    return redirect()->back()->with('error', 'Anda hanya memiliki akses Read-Only. Hubungi Admin Gudang untuk perubahan data.');
                }
            }

            // Also block create pages for stok and user management
            if ($uri === 'stokmasuk/create' || $uri === 'stokkeluar/create') {
                return redirect()->back()->with('error', 'Anda hanya memiliki akses Read-Only.');
            }

            // Block users & inbox pages entirely for pemilik
            if (str_starts_with($uri, 'users') || str_starts_with($uri, 'inbox')) {
                return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }

        // === SUPPLIER ROLE RESTRICTIONS ===
        if ($role === 'supplier') {
            // Supplier can ONLY access supplier-portal/* and profile/*
            $allowed = ['supplier-portal', 'profile', 'logout'];
            $isAllowed = false;
            foreach ($allowed as $path) {
                if (str_starts_with($uri, $path)) {
                    $isAllowed = true;
                    break;
                }
            }
            if (!$isAllowed) {
                return redirect()->to('/supplier-portal/dashboard')->with('error', 'Anda hanya memiliki akses ke Portal Supplier.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
