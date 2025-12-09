<?php
namespace App\Models;

use CodeIgniter\Model;

class DiagnosisModel extends Model
{
    protected $table = 'diagnosis';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_diagnosis', 
        'nama_pasien', 
        'usia', 
        'jenis_kelamin', 
        'gejala_terpilih', 
        'hasil_diagnosis', 
        'persentase',
        'created_at'
    ];
    
    protected $useTimestamps = false;
    
    public function getAllDiagnosis()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }
    
    public function getDiagnosisByKode($kode)
    {
        return $this->where('kode_diagnosis', $kode)->first();
    }
    
    public function getStatistikBulanIni($month, $year)
    {
        return $this->select("DATE(created_at) as tanggal, COUNT(*) as jumlah")
            ->where('MONTH(created_at)', $month)
            ->where('YEAR(created_at)', $year)
            ->groupBy('DATE(created_at)')
            ->orderBy('tanggal', 'ASC')
            ->findAll();
    }
    
    public function getDistribusiPenyakit($month, $year)
    {
        return $this->select("hasil_diagnosis, COUNT(*) as jumlah")
            ->where('MONTH(created_at)', $month)
            ->where('YEAR(created_at)', $year)
            ->groupBy('hasil_diagnosis')
            ->findAll();
    }
}