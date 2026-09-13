<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        // Kosongkan tabel dulu jika mau di-seed ulang
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        $this->db->table('transaksi_stok')->truncate();
        $this->db->table('bahan_baku')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');

        // 1. Bahan Baku
        $bahanBaku = [
            [
                'kode_barang' => 'BB-001', 'nama_barang' => 'Kain Kanvas 12oz', 
                'kategori' => 'kain', 'satuan' => 'Roll', 'rata_rata_pemakaian' => 20, 
                'lead_time' => 3, 'safety_stock' => 10, 'stok_tersedia' => 65, 
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'kode_barang' => 'BB-002', 'nama_barang' => 'Kain Furing', 
                'kategori' => 'kain', 'satuan' => 'Roll', 'rata_rata_pemakaian' => 15, 
                'lead_time' => 2, 'safety_stock' => 20, 'stok_tersedia' => 70, 
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'kode_barang' => 'BB-003', 'nama_barang' => 'Resleting YKK 50cm', 
                'kategori' => 'resleting', 'satuan' => 'Pcs', 'rata_rata_pemakaian' => 50, 
                'lead_time' => 5, 'safety_stock' => 100, 'stok_tersedia' => 800, 
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'kode_barang' => 'BB-004', 'nama_barang' => 'Benang Jahit Nilon', 
                'kategori' => 'benang', 'satuan' => 'Cones', 'rata_rata_pemakaian' => 5, 
                'lead_time' => 2, 'safety_stock' => 5, 'stok_tersedia' => 10, 
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'kode_barang' => 'BB-005', 'nama_barang' => 'Tali Webbing 3.8cm', 
                'kategori' => 'aksesoris', 'satuan' => 'Roll', 'rata_rata_pemakaian' => 10, 
                'lead_time' => 2, 'safety_stock' => 10, 'stok_tersedia' => 25, 
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')
            ],
        ];
        $this->db->table('bahan_baku')->insertBatch($bahanBaku);

        // 2. Transaksi Stok 6 bulan terakhir
        $transaksi = [];
        $jenisOpt = ['pembelian', 'pemakaian_produksi'];
        for ($i = 5; $i >= 0; $i--) {
            // Ambil bulan referensi
            $refMonth = date('Y-m-01');
            $refDate = strtotime("-$i months", strtotime($refMonth));
            $daysInMonth = date('t', $refDate);
            
            for ($j = 0; $j < rand(4, 10); $j++) {
                $day = rand(1, $daysInMonth);
                $date = date('Y-m-', $refDate) . str_pad($day, 2, '0', STR_PAD_LEFT);
                $jenis = $jenisOpt[array_rand($jenisOpt)];
                
                $transaksi[] = [
                    'no_transaksi' => 'TR-'.date('Ymd', strtotime($date)).'-'.rand(1000, 9999),
                    'tanggal' => $date,
                    'bahan_baku_id' => rand(1, 5),
                    'jenis_transaksi' => $jenis,
                    'jumlah' => $jenis == 'pembelian' ? rand(50, 200) : rand(10, 100),
                    'keterangan' => 'Dummy Data',
                    'created_at' => $date.' 10:00:00'
                ];
            }
        }
        $this->db->table('transaksi_stok')->insertBatch($transaksi);
    }
}
