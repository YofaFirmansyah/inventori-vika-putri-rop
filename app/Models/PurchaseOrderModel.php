<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $table            = 'purchase_orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'no_po', 'tanggal', 'bahan_baku_id', 'supplier_id', 'user_id',
        'jumlah', 'satuan', 'status', 'no_resi',
        'catatan_admin', 'catatan_supplier'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get all POs with joined bahan_baku, supplier, and user data
     */
    public function getWithRelations($filters = [])
    {
        $db = \Config\Database::connect();
        $builder = $db->table('purchase_orders po');
        $builder->select('po.*, bb.kode_barang, bb.nama_barang, s.nama_supplier, s.whatsapp as supplier_wa, s.telepon as supplier_telp, u.username');
        $builder->join('bahan_baku bb', 'bb.id = po.bahan_baku_id');
        $builder->join('supplier s', 's.id = po.supplier_id');
        $builder->join('users u', 'u.id = po.user_id', 'left');

        if (!empty($filters['status'])) {
            $builder->where('po.status', $filters['status']);
        }
        if (!empty($filters['supplier_id'])) {
            $builder->where('po.supplier_id', $filters['supplier_id']);
        }

        $builder->orderBy('po.created_at', 'DESC');
        return $builder->get()->getResult();
    }

    /**
     * Get POs for a specific supplier
     */
    public function getBySupplier($supplierId, $status = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('purchase_orders po');
        $builder->select('po.*, bb.kode_barang, bb.nama_barang, bb.satuan as satuan_barang, u.username as admin_name');
        $builder->join('bahan_baku bb', 'bb.id = po.bahan_baku_id');
        $builder->join('users u', 'u.id = po.user_id', 'left');
        $builder->where('po.supplier_id', $supplierId);

        if ($status) {
            $builder->where('po.status', $status);
        }

        $builder->orderBy('po.created_at', 'DESC');
        return $builder->get()->getResult();
    }

    /**
     * Count POs by status for a specific supplier (for dashboard widgets)
     */
    public function countByStatus($supplierId, $status)
    {
        return $this->where('supplier_id', $supplierId)
                     ->where('status', $status)
                     ->countAllResults();
    }

    /**
     * Get single PO with full relations
     */
    public function getDetail($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('purchase_orders po');
        $builder->select('po.*, bb.kode_barang, bb.nama_barang, bb.satuan as satuan_barang, s.kode_supplier, s.nama_supplier, s.alamat as supplier_alamat, s.telepon as supplier_telp, s.whatsapp as supplier_wa, s.email as supplier_email, u.username');
        $builder->join('bahan_baku bb', 'bb.id = po.bahan_baku_id');
        $builder->join('supplier s', 's.id = po.supplier_id');
        $builder->join('users u', 'u.id = po.user_id', 'left');
        $builder->where('po.id', $id);

        return $builder->get()->getRow();
    }

    /**
     * Generate next PO number
     */
    public function generateNoPO()
    {
        $today = date('Ymd');
        $prefix = 'PO-' . $today . '-';

        $last = $this->like('no_po', $prefix, 'after')
                     ->orderBy('id', 'DESC')
                     ->first();

        $urutan = 1;
        if ($last) {
            $parts = explode('-', $last->no_po);
            $lastNum = end($parts);
            $urutan = (int)$lastNum + 1;
        }

        return $prefix . sprintf('%03d', $urutan);
    }
}
