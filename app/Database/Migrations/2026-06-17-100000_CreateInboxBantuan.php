<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInboxBantuan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'email_whatsapp' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'pesan' => [
                'type' => 'TEXT',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['unread', 'read'],
                'default'    => 'unread',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('inbox_bantuan');
    }

    public function down()
    {
        $this->forge->dropTable('inbox_bantuan', true);
    }
}
