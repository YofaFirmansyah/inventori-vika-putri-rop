<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanBakuModel extends Model
{
    protected $table            = 'bahan_baku';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_barang', 'nama_barang', 'kategori', 'satuan', 
        'rata_rata_pemakaian', 'lead_time', 'safety_stock', 'stok_tersedia'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAllWithROP()
    {
        $items = $this->orderBy('id', 'DESC')->findAll();
        foreach ($items as &$item) {
            // ROP = (d x L) + SS
            $item->rop = ($item->rata_rata_pemakaian * $item->lead_time) + $item->safety_stock;
            
            // Status Kekurangan Stok
            if ($item->stok_tersedia <= $item->rop) {
                $item->status = 'Kekurangan Stok';
            } elseif ($item->stok_tersedia > $item->rop && $item->stok_tersedia <= ($item->rop + $item->safety_stock)) {
                $item->status = 'Warning';
            } else {
                $item->status = 'Aman';
            }
        }
        return $items;
    }
}
