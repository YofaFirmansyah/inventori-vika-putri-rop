<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PurchaseOrderModel;
use App\Models\SupplierModel;

class SupplierPortal extends BaseController
{
    protected $poModel;
    protected $supplierModel;

    public function __construct()
    {
        $session = \Config\Services::session();
        
        // If not logged in as supplier, send non-suppliers to dashboard, but suppliers without ID to logout
        if ($session->get('role') !== 'supplier') {
            header('Location: ' . base_url('dashboard'));
            exit;
        }

        $supplierId = $session->get('supplier_id');

        // If supplier_id is missing from session, try to recover from database
        if (!$supplierId && $session->get('user_id')) {
            $db = \Config\Database::connect();
            $user = $db->table('users')->where('id', $session->get('user_id'))->get()->getRow();
            if ($user && $user->supplier_id) {
                $supplierId = $user->supplier_id;
                $session->set('supplier_id', $supplierId);
            }
        }

        if (!$supplierId) {
            // Unlinked supplier account - redirect to logout to prevent infinite loop with RoleFilter
            header('Location: ' . base_url('logout'));
            exit;
        }

        $this->poModel = new PurchaseOrderModel();
        $this->supplierModel = new SupplierModel();
    }

    public function dashboard()
    {
        $supplierId = session()->get('supplier_id');
        
        $data = [
            'title' => 'Dashboard Supplier',
            'pending_count' => $this->poModel->countByStatus($supplierId, 'pending'),
            'diproses_count' => $this->poModel->countByStatus($supplierId, 'diproses'),
            'dikirim_count' => $this->poModel->countByStatus($supplierId, 'dikirim'),
            'selesai_count' => $this->poModel->countByStatus($supplierId, 'selesai'),
            'recent_pos' => array_slice($this->poModel->getBySupplier($supplierId), 0, 5),
            'supplier' => $this->supplierModel->find($supplierId)
        ];

        return view('supplier_portal/dashboard', $data);
    }

    public function poList()
    {
        $supplierId = session()->get('supplier_id');
        $status = $this->request->getGet('status');

        $data = [
            'title' => 'Daftar PO Masuk',
            'po_list' => $this->poModel->getBySupplier($supplierId, $status),
            'status_filter' => $status
        ];

        return view('supplier_portal/po_list', $data);
    }

    public function poDetail($id)
    {
        $supplierId = session()->get('supplier_id');
        $po = $this->poModel->getDetail($id);

        if (!$po || $po->supplier_id != $supplierId) {
            return redirect()->to(base_url('supplier-portal/po'))->with('error', 'PO tidak ditemukan atau tidak berhak mengakses.');
        }

        $data = [
            'title' => 'Detail PO',
            'po' => $po
        ];

        return view('supplier_portal/po_detail', $data);
    }

    public function updateStatus($id)
    {
        $supplierId = session()->get('supplier_id');
        $po = $this->poModel->getDetail($id);

        if (!$po || $po->supplier_id != $supplierId) {
            return redirect()->to(base_url('supplier-portal/po'))->with('error', 'Akses ditolak.');
        }

        $newStatus = $this->request->getPost('new_status');
        $catatanSupplier = $this->request->getPost('catatan_supplier');
        $noResi = $this->request->getPost('no_resi');

        // Validasi transisi status
        $validTransition = false;
        if ($po->status === 'pending' && $newStatus === 'diterima') $validTransition = true;
        if ($po->status === 'diterima' && $newStatus === 'diproses') $validTransition = true;
        if ($po->status === 'diproses' && $newStatus === 'dikirim') $validTransition = true;

        if (!$validTransition) {
            return redirect()->to(base_url('supplier-portal/po/detail/' . $id))->with('error', 'Perubahan status tidak valid.');
        }

        if ($newStatus === 'dikirim' && empty($noResi)) {
            return redirect()->to(base_url('supplier-portal/po/detail/' . $id))->with('error', 'Nomor Resi wajib diisi jika status dikirim.');
        }

        $updateData = [
            'status' => $newStatus,
            'catatan_supplier' => $catatanSupplier
        ];

        if ($newStatus === 'dikirim') {
            $updateData['no_resi'] = $noResi;
        }

        $this->poModel->update($id, $updateData);

        return redirect()->to(base_url('supplier-portal/po/detail/' . $id))->with('success', 'Status PO berhasil diperbarui.');
    }

    public function history()
    {
        $supplierId = session()->get('supplier_id');
        
        // Optional date filter logic can be added if requested by getGet, but we use history status
        $data = [
            'title' => 'Riwayat Transaksi',
            'po_list' => $this->poModel->getBySupplier($supplierId, 'selesai')
        ];

        return view('supplier_portal/history', $data);
    }

    public function cetakPO($id)
    {
        $supplierId = session()->get('supplier_id');
        $po = $this->poModel->getDetail($id);

        if (!$po || $po->supplier_id != $supplierId) {
            return redirect()->to(base_url('supplier-portal/history'))->with('error', 'PO tidak ditemukan atau tidak berhak mengakses.');
        }

        $data = [
            'title' => 'Cetak PO',
            'reportTitle' => 'PURCHASE ORDER',
            'po' => $po
        ];

        return view('supplier_portal/cetak_po', $data);
    }

    /**
     * Generate PDF download using dompdf
     */
    public function downloadPDF($id)
    {
        $supplierId = session()->get('supplier_id');
        $po = $this->poModel->getDetail($id);

        if (!$po || $po->supplier_id != $supplierId) {
            return redirect()->to(base_url('supplier-portal/history'))->with('error', 'PO tidak ditemukan.');
        }

        $data = [
            'title' => 'Cetak PO',
            'reportTitle' => 'PURCHASE ORDER',
            'po' => $po
        ];

        $html = view('supplier_portal/cetak_po_pdf', $data);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'PO_' . $po->no_po . '.pdf';
        $dompdf->stream($filename, ['Attachment' => true]);
        exit;
    }
}
