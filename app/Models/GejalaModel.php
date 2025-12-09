<?php
namespace App\Models;

use CodeIgniter\Model;

class GejalaModel extends Model
{
    protected $table = 'gejala';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_gejala', 'nama_gejala', 'deskripsi', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getAllGejala()
    {
        return $this->orderBy('kode_gejala', 'ASC')->findAll();
    }
    
    public function getGejalaByKode($kode)
    {
        return $this->where('kode_gejala', $kode)->first();
    }
    
    public function countAll()
    {
        return $this->countAllResults();
    }
    
    public function getGejalaByIds($ids)
    {
        if (empty($ids)) return [];
        return $this->whereIn('id', $ids)->findAll();
    }
    
    public function getLastKodeGejala()
    {
        return $this->select('kode_gejala')->orderBy('id', 'DESC')->first();
    }

    /**
     * Get gejala with pagination for admin
     */
    public function getGejalaPaginated($perPage = 10)
    {
        return $this->orderBy('kode_gejala', 'ASC')->paginate($perPage);
    }

    /**
     * Search gejala by name or code
     */
    public function searchGejala($keyword)
    {
        return $this->like('nama_gejala', $keyword)
                    ->orLike('kode_gejala', $keyword)
                    ->orLike('deskripsi', $keyword)
                    ->orderBy('kode_gejala', 'ASC')
                    ->findAll();
    }
}