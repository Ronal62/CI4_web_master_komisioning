<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMerkRTUGarduInduk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_rtugi' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_rtugi' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ]
        ]);
        $this->forge->addKey('id_rtugi', true);
        $this->forge->createTable('tb_merkrtugi');
    }

    public function down()
    {
        $this->forge->dropTable('tb_merkrtugi');
    }
}
