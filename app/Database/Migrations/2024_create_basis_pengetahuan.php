<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBasisPengetahuan extends Migration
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
            'penyakit_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'gejala_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true
            ],
            'probabilitas' => [
                'type' => 'DECIMAL',
                'constraint' => '5,4',
                'default' => 0.0000
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('penyakit_id', 'penyakit', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('gejala_id', 'gejala', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addUniqueKey(['penyakit_id', 'gejala_id']);
        $this->forge->createTable('basis_pengetahuan');
        
        // Insert default probabilitas berdasarkan jurnal
        $defaultProbabilitas = [
            // Diabetes Tipe 1 (P001)
            ['penyakit_id' => 1, 'gejala_id' => 1, 'probabilitas' => 0.95],  // G001
            ['penyakit_id' => 1, 'gejala_id' => 2, 'probabilitas' => 0.85],  // G002
            ['penyakit_id' => 1, 'gejala_id' => 3, 'probabilitas' => 0.90],  // G003
            ['penyakit_id' => 1, 'gejala_id' => 4, 'probabilitas' => 0.70],  // G004
            ['penyakit_id' => 1, 'gejala_id' => 5, 'probabilitas' => 0.80],  // G005
            ['penyakit_id' => 1, 'gejala_id' => 7, 'probabilitas' => 0.75],  // G007
            ['penyakit_id' => 1, 'gejala_id' => 8, 'probabilitas' => 0.65],  // G008
            
            // Diabetes Tipe 2 (P002)
            ['penyakit_id' => 2, 'gejala_id' => 1, 'probabilitas' => 0.85],  // G001
            ['penyakit_id' => 2, 'gejala_id' => 2, 'probabilitas' => 0.75],  // G002
            ['penyakit_id' => 2, 'gejala_id' => 3, 'probabilitas' => 0.80],  // G003
            ['penyakit_id' => 2, 'gejala_id' => 4, 'probabilitas' => 0.65],  // G004
            ['penyakit_id' => 2, 'gejala_id' => 6, 'probabilitas' => 0.90],  // G006
            ['penyakit_id' => 2, 'gejala_id' => 7, 'probabilitas' => 0.70],  // G007
            ['penyakit_id' => 2, 'gejala_id' => 8, 'probabilitas' => 0.80],  // G008
        ];
        
        $this->db->table('basis_pengetahuan')->insertBatch($defaultProbabilitas);
    }

    public function down()
    {
        $this->forge->dropTable('basis_pengetahuan');
    }
}