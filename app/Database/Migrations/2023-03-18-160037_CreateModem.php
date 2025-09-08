<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateModem extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_modem' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_modem' => [
                'type'       => 'VARCHAR',
                'constraint' => '11',
            ],
            'sinyal' => [
                'type'       => 'VARCHAR',
                'constraint' => '2',
            ]
        ]);
        $this->forge->addKey('id_modem', true);
        $this->forge->createTable('tb_modem');
    }

    public function down()
    {
        $this->forge->dropTable('tb_modem');
    }
}
