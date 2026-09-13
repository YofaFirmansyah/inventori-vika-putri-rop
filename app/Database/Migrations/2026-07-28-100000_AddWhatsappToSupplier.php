<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWhatsappToSupplier extends Migration
{
    public function up()
    {
        $this->forge->addColumn('supplier', [
            'whatsapp' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
                'after'      => 'telepon',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'whatsapp',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('supplier', 'whatsapp');
        $this->forge->dropColumn('supplier', 'email');
    }
}
