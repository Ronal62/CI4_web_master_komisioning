<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSectoral extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_sec' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_sec' => [
                'type'       => 'VARCHAR',
                'constraint' => '14',
            ]
        ]);
        $this->forge->addKey('id_sec', true);
        $this->forge->createTable('tb_sectoral');
    }

    public function down()
    {
        $this->forge->dropTable('tb_sectoral');
    }
}
