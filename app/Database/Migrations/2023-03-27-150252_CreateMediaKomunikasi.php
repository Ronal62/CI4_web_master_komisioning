<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMediaKomunikasi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_medkom' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_medkom' => [
                'type'       => 'VARCHAR',
                'constraint' => '15',
            ]
        ]);
        $this->forge->addKey('id_medkom', true);
        $this->forge->createTable('tb_medkom');
    }

    public function down()
    {
        $this->forge->dropTable('tb_medkom');
    }
}
