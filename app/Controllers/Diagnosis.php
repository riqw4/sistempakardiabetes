<?php

namespace App\Controllers;

use App\Models\GejalaModel;
use App\Models\PenyakitModel;
use App\Models\DiagnosisModel;

class Diagnosis extends BaseController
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
        $data = [
            'title' => 'Diagnosis Diabetes',
            'gejala' => $this->gejalaModel->getAllGejala()
        ];
        
        return view('diagnosis', $data);
    }
    
    public function proses()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('/diagnosis');
        }
        
        $gejalaTerpilih = $this->request->getPost('gejala');
        $namaPasien = $this->request->getPost('nama_pasien');
        $usia = $this->request->getPost('usia');
        $jenisKelamin = $this->request->getPost('jenis_kelamin');
        
        // Validasi input
        if (empty($gejalaTerpilih) || empty($namaPasien) || empty($usia) || empty($jenisKelamin)) {
            return redirect()->back()->withInput()->with('error', 'Semua field harus diisi!');
        }
        
        if (!is_array($gejalaTerpilih) || count($gejalaTerpilih) === 0) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu gejala!');
        }
        
        // Algoritma Naive Bayes
        $hasil = $this->hitungNaiveBayes($gejalaTerpilih);
        
        $kodeDiagnosis = 'DIA-' . date('YmdHis');
        
        // Get gejala names for display
        $gejalaNames = [];
        foreach ($gejalaTerpilih as $kode) {
            $gejala = $this->gejalaModel->getGejalaByKode($kode);
            $gejalaNames[] = $gejala ? $gejala['nama_gejala'] : $kode;
        }
        
        $dataDiagnosis = [
            'kode_diagnosis' => $kodeDiagnosis,
            'nama_pasien' => $namaPasien,
            'usia' => $usia,
            'jenis_kelamin' => $jenisKelamin,
            'gejala_terpilih' => json_encode($gejalaNames),
            'hasil_diagnosis' => json_encode($hasil),
            'persentase' => $hasil['max_probability'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->diagnosisModel->insert($dataDiagnosis)) {
            $data = [
                'title' => 'Hasil Diagnosis',
                'hasil' => $hasil,
                'kode_diagnosis' => $kodeDiagnosis,
                'nama_pasien' => $namaPasien,
                'gejala_terpilih' => $gejalaNames
            ];
            
            return view('hasil_diagnosis', $data);
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan hasil diagnosis!');
        }
    }
    
    public function hasil()
    {
        $data = [
            'title' => 'Hasil Diagnosis'
        ];
        
        return view('hasil_diagnosis', $data);
    }
    
    private function hitungNaiveBayes($gejalaTerpilih)
    {
        // Data training berdasarkan penelitian diabetes
        $trainingData = [
            'P001' => [ // Diabetes Tipe 1
                'prior' => 0.35, // 35% dari total kasus
                'gejala' => [
                    'G001' => 0.95, 'G002' => 0.90, 'G003' => 0.85, 'G004' => 0.75,
                    'G005' => 0.80, 'G006' => 0.70, 'G007' => 0.65, 'G008' => 0.60,
                    'G009' => 0.55, 'G010' => 0.50, 'G011' => 0.45, 'G012' => 0.40,
                    'G013' => 0.35, 'G014' => 0.30, 'G015' => 0.25, 'G016' => 0.20,
                    'G017' => 0.15, 'G018' => 0.10, 'G019' => 0.05
                ]
            ],
            'P002' => [ // Diabetes Tipe 2
                'prior' => 0.65, // 65% dari total kasus  
                'gejala' => [
                    'G001' => 0.85, 'G002' => 0.80, 'G003' => 0.75, 'G004' => 0.70,
                    'G005' => 0.65, 'G006' => 0.60, 'G007' => 0.55, 'G008' => 0.50,
                    'G009' => 0.45, 'G010' => 0.40, 'G011' => 0.35, 'G012' => 0.30,
                    'G013' => 0.25, 'G014' => 0.20, 'G015' => 0.15, 'G016' => 0.10,
                    'G017' => 0.05, 'G018' => 0.03, 'G019' => 0.01
                ]
            ]
        ];

        $probabilities = [];
        $totalEvidence = 0;
        
        // Hitung posterior probability untuk setiap penyakit
        foreach ($trainingData as $penyakitKode => $data) {
            $posterior = $data['prior']; // P(C)
            
            foreach ($gejalaTerpilih as $gejalaKode) {
                if (isset($data['gejala'][$gejalaKode])) {
                    // P(F|C) - probability gejala diberikan penyakit
                    $posterior *= $data['gejala'][$gejalaKode];
                } else {
                    // Laplace smoothing untuk gejala yang tidak ada dalam training
                    $posterior *= 0.001;
                }
            }
            
            $probabilities[$penyakitKode] = $posterior;
            $totalEvidence += $posterior;
        }
        
        // Normalisasi probabilities (P(C|F) = P(C) * P(F|C) / P(F))
        if ($totalEvidence > 0) {
            foreach ($probabilities as $penyakitKode => $probability) {
                $probabilities[$penyakitKode] = ($probability / $totalEvidence) * 100;
            }
        } else {
            // Default probabilities jika total evidence 0
            foreach ($probabilities as $penyakitKode => $probability) {
                $probabilities[$penyakitKode] = 50.0; // Default 50%
            }
        }
        
        // Cari probability tertinggi
        $maxProbability = max($probabilities);
        $diagnosedDisease = array_search($maxProbability, $probabilities);
        
        $penyakit = $this->penyakitModel->getPenyakitByKode($diagnosedDisease);
        
        // Jika penyakit tidak ditemukan, gunakan default
        if (!$penyakit) {
            $penyakit = $this->penyakitModel->getPenyakitByKode('P001'); // Default ke Diabetes Tipe 1
        }
        
        return [
            'penyakit' => $penyakit,
            'probabilities' => $probabilities,
            'max_probability' => $maxProbability,
            'diagnosed_disease' => $diagnosedDisease
        ];
    }

    /**
     * Get diagnosis history for API
     */
    public function apiRiwayat()
    {
        if (!$this->request->is('ajax')) {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $diagnosis = $this->diagnosisModel->orderBy('created_at', 'DESC')->findAll(10);
        
        return $this->jsonResponse([
            'success' => true,
            'data' => $diagnosis
        ]);
    }

    /**
     * Get diagnosis detail for API
     */
    public function apiDetail($id)
    {
        if (!$this->request->is('ajax')) {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $diagnosis = $this->diagnosisModel->find($id);
        
        if (!$diagnosis) {
            return $this->jsonResponse(['error' => 'Data tidak ditemukan'], 404);
        }

        return $this->jsonResponse([
            'success' => true,
            'data' => $diagnosis
        ]);
    }
}