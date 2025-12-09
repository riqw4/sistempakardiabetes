<?php
namespace App\Models;

use CodeIgniter\Model;

class BasisPengetahuanModel extends Model
{
    protected $table = 'basis_pengetahuan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['penyakit_id', 'gejala_id', 'probabilitas', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getProbabilitasByPenyakit($penyakit_id)
    {
        return $this->where('penyakit_id', $penyakit_id)->findAll();
    }
    
    public function getProbabilitas($penyakit_id, $gejala_id)
    {
        return $this->where([
            'penyakit_id' => $penyakit_id,
            'gejala_id' => $gejala_id
        ])->first();
    }
    
    public function updateProbabilitas($penyakit_id, $gejala_id, $probabilitas)
    {
        $existing = $this->getProbabilitas($penyakit_id, $gejala_id);
        
        if ($existing) {
            return $this->update($existing['id'], ['probabilitas' => $probabilitas]);
        } else {
            return $this->insert([
                'penyakit_id' => $penyakit_id,
                'gejala_id' => $gejala_id,
                'probabilitas' => $probabilitas
            ]);
        }
    }
    
    public function getAllWithRelations()
    {
        return $this->select('basis_pengetahuan.*, penyakit.nama_penyakit, penyakit.kode_penyakit, gejala.nama_gejala, gejala.kode_gejala')
            ->join('penyakit', 'penyakit.id = basis_pengetahuan.penyakit_id')
            ->join('gejala', 'gejala.id = basis_pengetahuan.gejala_id')
            ->orderBy('penyakit.kode_penyakit', 'ASC')
            ->orderBy('gejala.kode_gejala', 'ASC')
            ->findAll();
    }
}