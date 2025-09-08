<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGarduInduk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_gi' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_gi' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'nama_dcc' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'alamat_gi' => [
                'type'       => 'TEXT',
            ],
            'ip_gi' => [
                'type'       => 'VARCHAR',
                'constraint' => '15',
            ],
            'no_hp' => [
                'type'       => 'VARCHAR',
                'constraint' => '12',
            ]
        ]);
        $this->forge->addKey('id_gi', true);
        $this->forge->createTable('tb_garduinduk');
    }

    public function down()
    {
        $this->forge->dropTable('tb_garduinduk');
    }
}
