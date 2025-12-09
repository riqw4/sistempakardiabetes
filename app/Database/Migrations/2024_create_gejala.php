<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGejala extends Migration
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
            'kode_gejala' => [
                'type' => 'VARCHAR',
                'constraint' => '10'
            ],
            'nama_gejala' => [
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
        $this->forge->createTable('gejala');
        
        // Insert gejala data
        $gejala = [
            ['kode_gejala' => 'G001', 'nama_gejala' => 'Sering buang air kecil (poliuri)'],
            ['kode_gejala' => 'G002', 'nama_gejala' => 'Sering merasa lapar (polifagi)'],
            ['kode_gejala' => 'G003', 'nama_gejala' => 'Sering merasa haus (polidipsi)'],
            ['kode_gejala' => 'G004', 'nama_gejala' => 'Penglihatan kabur'],
            ['kode_gejala' => 'G005', 'nama_gejala' => 'Berat badan turun drastis'],
            ['kode_gejala' => 'G006', 'nama_gejala' => 'Obesitas'],
            ['kode_gejala' => 'G007', 'nama_gejala' => 'Luka sulit sembuh'],
            ['kode_gejala' => 'G008', 'nama_gejala' => 'Sering merasa lelah'],
            ['kode_gejala' => 'G009', 'nama_gejala' => 'Infeksi kulit berulang'],
            ['kode_gejala' => 'G010', 'nama_gejala' => 'Kaki kebas / sering kesemutan'],
            ['kode_gejala' => 'G011', 'nama_gejala' => 'Usia >20'],
            ['kode_gejala' => 'G012', 'nama_gejala' => 'Gatal-gatal'],
            ['kode_gejala' => 'G013', 'nama_gejala' => 'Gusi sering infeksi dan luka'],
            ['kode_gejala' => 'G014', 'nama_gejala' => 'Sering mengantuk'],
            ['kode_gejala' => 'G015', 'nama_gejala' => 'Mudah terserang influenza'],
            ['kode_gejala' => 'G016', 'nama_gejala' => 'Pendengaran berkurang'],
            ['kode_gejala' => 'G017', 'nama_gejala' => 'Memiliki keluarga yang terkena diabetes'],
            ['kode_gejala' => 'G018', 'nama_gejala' => 'Tekanan darah tinggi'],
            ['kode_gejala' => 'G019', 'nama_gejala' => 'Air seni dikerubuti semut'],
            ['kode_gejala' => 'G020', 'nama_gejala' => 'Acanthosis nigricans (leher menghitam)'],
            ['kode_gejala' => 'G021', 'nama_gejala' => 'Usia <20'],
            ['kode_gejala' => 'G022', 'nama_gejala' => 'Enuresis (tidak bisa menahan BAK/ mengompol)'],
            ['kode_gejala' => 'G023', 'nama_gejala' => 'Hipperglikemia'],
            ['kode_gejala' => 'G024', 'nama_gejala' => 'Nokturia'],
            ['kode_gejala' => 'G025', 'nama_gejala' => 'Nafas berbau keton'],
            ['kode_gejala' => 'G026', 'nama_gejala' => 'Mual, muntah, sakit perut']
        ];
        
        $this->db->table('gejala')->insertBatch($gejala);
    }

    public function down()
    {
        $this->forge->dropTable('gejala');
    }
}