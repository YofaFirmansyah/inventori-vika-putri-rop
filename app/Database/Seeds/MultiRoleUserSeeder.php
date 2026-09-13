<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MultiRoleUserSeeder extends Seeder
{
    public function run()
    {
        // Update existing admin user to admin_gudang
        $this->db->table('users')
            ->where('username', 'admin')
            ->update(['role' => 'admin_gudang']);

        // Add produksi user if not exists
        $exists = $this->db->table('users')->where('username', 'produksi')->countAllResults();
        if ($exists === 0) {
            $this->db->table('users')->insert([
                'username'   => 'produksi',
                'password'   => password_hash('produksi123', PASSWORD_DEFAULT),
                'role'       => 'produksi',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // Add pemilik user if not exists
        $exists = $this->db->table('users')->where('username', 'pemilik')->countAllResults();
        if ($exists === 0) {
            $this->db->table('users')->insert([
                'username'   => 'pemilik',
                'password'   => password_hash('pemilik123', PASSWORD_DEFAULT),
                'role'       => 'pemilik',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
