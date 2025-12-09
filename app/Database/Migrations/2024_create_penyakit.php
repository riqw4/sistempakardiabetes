<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenyakit extends Migration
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
            'kode_penyakit' => [
                'type' => 'VARCHAR',
                'constraint' => '10'
            ],
            'nama_penyakit' => [
                'type' => 'VARCHAR',
                'constraint' => '100'
            ],
            'deskripsi' => [
                'type' => 'TEXT'
            ],
            'solusi' => [
                'type' => 'TEXT'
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
        $this->forge->createTable('penyakit');
        
        // Insert penyakit data
        $penyakit = [
            [
                'kode_penyakit' => 'P001',
                'nama_penyakit' => 'Diabetes Tipe 1',
                'deskripsi' => 'Diabetes tipe 1 disebabkan oleh kerusakan pankreas dimana pankreas tidak dapat menghasilkan insulin.',
                'solusi' => '1. Terapi insulin rutin\n2. Monitoring gula darah secara berkala\n3. Diet sehat dan seimbang\n4. Olahraga teratur\n5. Konsultasi dokter spesialis endokrin'
            ],
            [
                'kode_penyakit' => 'P002',
                'nama_penyakit' => 'Diabetes Tipe 2',
                'deskripsi' => 'Diabetes tipe 2 disebabkan oleh resistensi insulin yang berarti insulin cukup tetapi tidak bekerja dengan baik dalam mengontrol kadar gula darah.',
                'solusi' => '1. Pengaturan pola makan\n2. Olahraga teratur\n3. Obat oral anti-diabetes\n4. Monitoring gula darah\n5. Pengendalian berat badan\n6. Hindari makanan tinggi gula'
            ]
        ];
        
        $this->db->table('penyakit')->insertBatch($penyakit);
    }

    public function down()
    {
        $this->forge->dropTable('penyakit');
    }
}