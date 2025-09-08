<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateFormKomisioningKeypoint extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_formkp' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'tgl_komisioning' => [
                'type'       => 'DATETIME',
            ],
            'nama_lbs' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'id_merkrtu' => [
                'type'       => 'INT',
            ],
            'id_modem' => [
                'type'       => 'INT',
            ],
            'rtu_addrs' => [
                'type'       => 'TEXT',
            ],
            'id_medkom' => [
                'type'       => 'INT',
            ],
            'ip_kp' => [
                'type'       => 'TEXT',
            ],
            'id_gi' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'nama_peny' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'id_sec' => [
                'type'       => 'INT',
            ],
            's_cb' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_cb2' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_lr' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_door' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_acf' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_dcf' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_dcd' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_hlt' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_sf6' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_fir' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_fis' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_fit' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_fin' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_comf' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_lruf' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'c_cb' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'c_cb2' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'c_hlt' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'c_rst' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'ir_rtu' => [
                'type'       => 'INT',
            ],
            'ir_ms' => [
                'type'       => 'INT',
            ],
            'ir_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'is_rtu' => [
                'type'       => 'INT',
            ],
            'is_ms' => [
                'type'       => 'INT',
            ],
            'is_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'it_rtu' => [
                'type'       => 'INT',
            ],
            'it_ms' => [
                'type'       => 'INT',
            ],
            'it_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vr_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vr_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vr_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vs_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vs_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vs_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vt_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vt_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'vt_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'sign_kp' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'id_komkp' => [
                'type'       => 'INT',
            ],
            'nama_user' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'id_picmaster' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'pelrtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
            ],
            'ketkp' => [
                'type'       => 'VARCHAR',
                'constraint' => '500',
            ],
            'lastupdate' => [
                'type'       => 'TIMESTAMP',
                'default'    => new RawSql('CURRENT_TIMESTAMP')
            ]
        ]);
        $this->forge->addKey('id_formkp', true);
        $this->forge->createTable('tb_formkp');
    }

    public function down()
    {
        $this->forge->dropTable('tb_formkp');
    }
}
