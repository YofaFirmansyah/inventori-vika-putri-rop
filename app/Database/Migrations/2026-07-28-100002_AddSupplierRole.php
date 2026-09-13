<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSupplierRole extends Migration
{
    public function up()
    {
        // Expand role ENUM to include 'supplier'
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin_gudang', 'produksi', 'pemilik', 'supplier'],
                'default'    => 'admin_gudang',
            ],
        ]);

        // Add supplier_id FK to link user account to supplier data
        $this->forge->addColumn('users', [
            'supplier_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'role',
            ],
            'is_verified' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'null'       => false,
                'after'      => 'supplier_id',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'supplier_id');
        $this->forge->dropColumn('users', 'is_verified');

        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin_gudang', 'produksi', 'pemilik'],
                'default'    => 'admin_gudang',
            ],
        ]);
    }
}
