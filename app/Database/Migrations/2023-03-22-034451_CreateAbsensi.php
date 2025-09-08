<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateAbsensi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_absens' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_absen' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'tgl_absen' => [
                'type'       => 'DATETIME',
            ],
            'id_absen' => [
                'type'       => 'INT',
            ],
            'ket_absen' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'lastupdate' => [
                'type'       => 'TIMESTAMP',
                'default'    => new RawSql('CURRENT_TIMESTAMP')
            ]
        ]);
        $this->forge->addKey('id_absens', true);
        $this->forge->createTable('tb_absensi');
    }

    public function down()
    {
        $this->forge->dropTable('tb_absensi');
    }
}
