<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Admin extends Seeder
{
    public function run()
    {
        $data = [
            'nama_admin' => "rimuru",
            'username' => 'rim',
            'password' => password_hash('12345', PASSWORD_BCRYPT)
        ];
        $this->db->table('tb_admin')->insert($data);
    }
}
