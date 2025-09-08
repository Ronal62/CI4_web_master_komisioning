<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateFormPenyulang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_peny' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'tgl_kom' => [
                'type'       => 'DATETIME',
            ],
            'nama_peny' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'id_gi' => [
                'type'       => 'INT',
            ],
            'id_rtugi' => [
                'type'       => 'INT',
            ],
            'rtu_addrs' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'id_medkom' => [
                'type'       => 'INT',
            ],
            's_cb' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_lr' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_ocr' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_ocri' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_dgr' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_cbtr' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_ar' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_aru' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            's_tc' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'c_cb' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'c_aru' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'c_rst' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'c_tc' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'ir_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'is_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'it_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ir_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'is_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'it_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'ir_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'is_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'it_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'fir_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fis_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fit_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fin_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fir_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fis_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fit_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fin_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fir_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fis_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fit_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'fin_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'p_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'p_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'p_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'v_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'v_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'v_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'f_rtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'f_ms' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'f_scale' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'id_kompeny' => [
                'type'       => 'INT',
            ],
            'nama_user' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'id_pelms' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'pelrtu' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'ketpeny' => [
                'type'       => 'VARCHAR',
                'constraint' => '1000',
            ],
            'lastupdate' => [
                'type'       => 'TIMESTAMP',
                'default'    => new RawSql('CURRENT_TIMESTAMP')
            ]
        ]);
        $this->forge->addKey('id_peny', true);
        $this->forge->createTable('tb_formpeny');
    }

    public function down()
    {
        $this->forge->dropTable('tb_formpeny');
    }
}
