<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterBahanBaku extends Migration
{
    public function up()
    {
        $this->forge->addColumn('bahan_baku', [
            'rata_rata_pemakaian' => [
                'type'    => 'FLOAT',
                'default' => 0,
                'after'   => 'satuan'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('bahan_baku', 'rata_rata_pemakaian');
    }
}
