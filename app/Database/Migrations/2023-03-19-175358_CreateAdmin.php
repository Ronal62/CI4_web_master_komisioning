<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdmin extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_admin' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'nama_admin' => [
                'type' => 'VARCHAR',
                'constraint' => '25'
            ],
            'username' => [
                'type' => 'VARCHAR',
                'constraint' => '25'
            ],
            'password' => [
                'type' => 'TEXT'
            ]
        ]);
        $this->forge->addKey('id_admin', true);
        $this->forge->createTable('tb_admin');
    }

    public function down()
    {
        $this->forge->dropTable('tb_admin');
    }
}
