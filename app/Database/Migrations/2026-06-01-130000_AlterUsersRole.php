<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUsersRole extends Migration
{
    public function up()
    {
        // Modify the 'role' ENUM to support 3 roles
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin_gudang', 'produksi', 'pemilik'],
                'default'    => 'admin_gudang',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin'],
                'default'    => 'admin',
            ],
        ]);
    }
}
