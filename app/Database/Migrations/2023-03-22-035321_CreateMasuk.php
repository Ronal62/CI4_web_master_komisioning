<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasuk extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_masuk' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'jenis_masuk' => [
                'type'       => 'TEXT',
            ]
        ]);
        $this->forge->addKey('id_masuk', true);
        $this->forge->createTable('tb_masuk');
    }

    public function down()
    {
        $this->forge->dropTable('tb_masuk');
    }
}
