<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKomisioningKeypoint extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_komkp' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'jenis_komkp' => [
                'type'       => 'VARCHAR',
                'constraint' => '15',
            ]
        ]);
        $this->forge->addKey('id_komkp', true);
        $this->forge->createTable('tb_komkp');
    }

    public function down()
    {
        $this->forge->dropTable('tb_komkp');
    }
}
