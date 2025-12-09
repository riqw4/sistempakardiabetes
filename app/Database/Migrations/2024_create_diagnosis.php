<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDiagnosis extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'kode_diagnosis' => [
                'type' => 'VARCHAR',
                'constraint' => '20'
            ],
            'nama_pasien' => [
                'type' => 'VARCHAR',
                'constraint' => '100'
            ],
            'usia' => [
                'type' => 'INT',
                'constraint' => 3
            ],
            'jenis_kelamin' => [
                'type' => 'ENUM',
                'constraint' => ['L', 'P']
            ],
            'gejala_terpilih' => [
                'type' => 'TEXT'
            ],
            'hasil_diagnosis' => [
                'type' => 'TEXT'
            ],
            'persentase' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2'
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('diagnosis');
    }

    public function down()
    {
        $this->forge->dropTable('diagnosis');
    }
}