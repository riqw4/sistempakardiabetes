<?php
namespace App\Models;

use CodeIgniter\Model;

class PenyakitModel extends Model
{
    protected $table = 'penyakit';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kode_penyakit', 'nama_penyakit', 'deskripsi', 'solusi', 'pencegahan', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getAllPenyakit()
    {
        return $this->orderBy('kode_penyakit', 'ASC')->findAll();
    }
    
    public function getPenyakitByKode($kode)
    {
        return $this->where('kode_penyakit', $kode)->first();
    }
    
    public function countAll()
    {
        return $this->countAllResults();
    }
    
    public function getPenyakitById($id)
    {
        return $this->find($id);
    }
    
    public function getLastKodePenyakit()
    {
        return $this->select('kode_penyakit')->orderBy('id', 'DESC')->first();
    }
}