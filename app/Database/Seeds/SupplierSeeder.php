<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode_supplier' => 'SUP-001',
                'nama_supplier' => 'PT. Tekstil Indah Kanvas',
                'alamat'        => 'Jl. Industri No. 45, Tangerang, Banten',
                'telepon'       => '021-55501234',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_supplier' => 'SUP-002',
                'nama_supplier' => 'CV. YKK Aksesoris & Zipper',
                'alamat'        => 'Jl. Resleting Raya No. 12, Bandung, Jawa Barat',
                'telepon'       => '022-12345678',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_supplier' => 'SUP-003',
                'nama_supplier' => 'UD. Benang Makmur Sentosa',
                'alamat'        => 'Jl. Pasar Baru No. 8, Serang, Banten',
                'telepon'       => '0254-200567',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('supplier')->insertBatch($data);
    }
}
