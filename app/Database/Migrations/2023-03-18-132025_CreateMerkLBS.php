<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMerkLBS extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_merkrtu' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_merklbs' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ]
        ]);
        $this->forge->addKey('id_merkrtu', true);
        $this->forge->createTable('tb_merklbs');
    }

    public function down()
    {
        $this->forge->dropTable('tb_merklbs');
    }
}
