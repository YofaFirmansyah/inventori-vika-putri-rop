<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfileToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'no_telp' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
                'after'      => 'role',
            ],
            'foto_profile' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'default'    => 'default.png',
                'after'      => 'no_telp',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'no_telp');
        $this->forge->dropColumn('users', 'foto_profile');
    }
}
