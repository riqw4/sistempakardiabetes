<?php
namespace App\Controllers;

use App\Models\GejalaModel;
use App\Models\PenyakitModel;
use App\Models\DiagnosisModel;

class Home extends BaseController
{
    protected $gejalaModel;
    protected $penyakitModel;
    protected $diagnosisModel;
    
    public function __construct()
    {
        $this->gejalaModel = new GejalaModel();
        $this->penyakitModel = new PenyakitModel();
        $this->diagnosisModel = new DiagnosisModel();
    }
    
    public function index()
    {
        // Load helper gejala
        helper('gejala');
        
        $data = [
            'title' => 'Sistem Pakar Diagnosis Diabetes - Deteksi Dini Lebih Mudah',
            'gejala' => $this->gejalaModel->getAllGejala(),
            'penyakit' => $this->penyakitModel->getAllPenyakit(),
            'total_gejala' => $this->gejalaModel->countAll(),
            'total_penyakit' => $this->penyakitModel->countAll(),
            'total_diagnosis' => $this->diagnosisModel->countAll()
        ];
        
        return view('home', $data);
    }

    /**
     * About page
     */
    public function about()
    {
        $data = [
            'title' => 'Tentang Sistem - Sistem Pakar Diabetes'
        ];
        
        return view('about', $data);
    }

    /**
     * Contact page
     */
    public function contact()
    {
        $data = [
            'title' => 'Kontak - Sistem Pakar Diabetes'
        ];
        
        return view('contact', $data);
    }

    /**
     * API for home statistics
     */
    public function apiStats()
    {
        if (!$this->request->is('ajax')) {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $stats = [
            'total_gejala' => $this->gejalaModel->countAll(),
            'total_penyakit' => $this->penyakitModel->countAll(),
            'total_diagnosis' => $this->diagnosisModel->countAll(),
            'diagnosis_hari_ini' => $this->diagnosisModel->where('DATE(created_at)', date('Y-m-d'))->countAllResults()
        ];

        return $this->jsonResponse([
            'success' => true,
            'data' => $stats
        ]);
    }
}