<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePICMaster extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_picmaster' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_picmaster' => [
                'type'       => 'VARCHAR',
                'constraint' => '15',
            ]
        ]);
        $this->forge->addKey('id_picmaster', true);
        $this->forge->createTable('tb_picmaster');
    }

    public function down()
    {
        $this->forge->dropTable('tb_picmaster');
    }
}
