<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\GejalaModel;
use App\Models\PenyakitModel;
use App\Models\DiagnosisModel;
use App\Models\BasisPengetahuanModel;
use App\Models\LogModel;

class Admin extends BaseController
{
    protected $userModel;
    protected $gejalaModel;
    protected $penyakitModel;
    protected $diagnosisModel;
    protected $basisPengetahuanModel;
    protected $logModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->gejalaModel = new GejalaModel();
        $this->penyakitModel = new PenyakitModel();
        $this->diagnosisModel = new DiagnosisModel();
        $this->basisPengetahuanModel = new BasisPengetahuanModel();
        $this->logModel = new LogModel();
    }
    
    // ========== AUTHENTICATION ==========
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/admin/dashboard');
        }
        
        $data = [
            'title' => 'Login Admin - Sistem Pakar Diabetes'
        ];
        
        return view('admin/login', $data);
    }

    public function processLogin()
    {
        // Ambil data dari form
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        // Validasi sederhana
        if (empty($username) || empty($password)) {
            return redirect()->to('/admin/login')->with('error', 'Username dan password harus diisi!');
        }
        
        // Cari user di database
        $user = $this->userModel->where('username', $username)->first();
        
        // Verifikasi password
        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $sessionData = [
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'nama'       => $user['nama'],
                'level'      => $user['level'],
                'logged_in'  => true
            ];
            
            session()->set($sessionData);
            
            // Redirect ke dashboard
            return redirect()->to('/admin/dashboard')->with('success', 'Login berhasil! Selamat datang ' . $user['nama']);
        }
        
        // Jika gagal
        return redirect()->to('/admin/login')->with('error', 'Username atau password salah!');
    }

    public function dashboard()
    {
        // Cek login menggunakan method yang benar
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        // Load model untuk data dashboard
        $diagnosisModel = new DiagnosisModel();
        
        // Get data untuk dashboard
        $total_gejala = $this->gejalaModel->countAll();
        $total_penyakit = $this->penyakitModel->countAll();
        $total_diagnosis = $this->diagnosisModel->countAll();
        $total_users = $this->userModel->countAll();
        
        // Diagnosis hari ini
        $total_diagnosis_hari_ini = $this->diagnosisModel->where('DATE(created_at)', date('Y-m-d'))->countAllResults();
        
        // Diagnosis terbaru
        $diagnosis_terbaru = $this->diagnosisModel->orderBy('created_at', 'DESC')->findAll(5);
        
        $data = [
            'title' => 'Dashboard Admin',
            'sidebarActive' => 'dashboard',
            'total_gejala' => $total_gejala,
            'total_penyakit' => $total_penyakit,
            'total_diagnosis' => $total_diagnosis,
            'total_users' => $total_users,
            'total_diagnosis_hari_ini' => $total_diagnosis_hari_ini,
            'diagnosis_terbaru' => $diagnosis_terbaru
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/dashboard', $data);
    }
    
    public function logout()
    {
        // Hapus session
        session()->destroy();
        
        // Redirect ke login
        return redirect()->to('/admin/login')->with('success', 'Logout berhasil!');
    }

    

    // ========== MANAJEMEN GEJALA ==========
    public function gejala()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        $search = $this->request->getGet('search');
        $gejalaModel = new GejalaModel();
        
        if ($search) {
            $gejala = $gejalaModel->searchGejala($search);
            $total = count($gejala);
        } else {
            $gejala = $gejalaModel->getAllGejala();
            $total = count($gejala);
        }
        
        $data = [
            'title' => 'Manajemen Gejala',
            'gejala' => $gejala,
            'total' => $total,
            'search' => $search,
            'sidebarActive' => 'gejala'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/gejala', $data);
    }
    
    public function tambahGejala()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'kode_gejala' => 'required|is_unique[gejala.kode_gejala]',
                'nama_gejala' => 'required'
            ]);
            
            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
            
            $data = [
                'kode_gejala' => $this->request->getPost('kode_gejala'),
                'nama_gejala' => $this->request->getPost('nama_gejala'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Validasi kode gejala unik
            $existing = $this->gejalaModel->where('kode_gejala', $data['kode_gejala'])->first();
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'Kode gejala sudah digunakan!');
            }
            
            if ($this->gejalaModel->insert($data)) {
                $this->logActivity('Menambah gejala: ' . $data['nama_gejala']);
                return redirect()->to('/admin/gejala')->with('success', 'Gejala berhasil ditambahkan!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal menambahkan gejala!');
            }
        }
        
        // Generate kode gejala otomatis
        $lastGejala = $this->gejalaModel->getLastKodeGejala();
        $nextKode = 'G001';
        if ($lastGejala) {
            $lastNumber = intval(substr($lastGejala['kode_gejala'], 1));
            $nextKode = 'G' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        }
        
        $data = [
            'title' => 'Tambah Gejala',
            'next_kode' => $nextKode,
            'sidebarActive' => 'gejala'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/tambah_gejala', $data);
    }
    
    public function editGejala($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $gejala = $this->gejalaModel->find($id);
        if (!$gejala) {
            return redirect()->to('/admin/gejala')->with('error', 'Gejala tidak ditemukan!');
        }
        
        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'kode_gejala' => "required|is_unique[gejala.kode_gejala,id,{$id}]",
                'nama_gejala' => 'required'
            ]);
            
            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
            
            $data = [
                'kode_gejala' => $this->request->getPost('kode_gejala'),
                'nama_gejala' => $this->request->getPost('nama_gejala'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Validasi kode gejala unik (kecuali untuk data yang sama)
            $existing = $this->gejalaModel->where('kode_gejala', $data['kode_gejala'])->where('id !=', $id)->first();
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'Kode gejala sudah digunakan!');
            }
            
            if ($this->gejalaModel->update($id, $data)) {
                $this->logActivity('Mengedit gejala: ' . $data['nama_gejala']);
                return redirect()->to('/admin/gejala')->with('success', 'Gejala berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate gejala!');
            }
        }
        
        $data = [
            'title' => 'Edit Gejala',
            'gejala' => $gejala,
            'sidebarActive' => 'gejala'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/edit_gejala', $data);
    }
    
    public function hapusGejala($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $gejala = $this->gejalaModel->find($id);
        if (!$gejala) {
            return redirect()->to('/admin/gejala')->with('error', 'Gejala tidak ditemukan!');
        }
        
        // Cek apakah gejala digunakan di basis pengetahuan
        $usedInKnowledge = $this->basisPengetahuanModel->where('gejala_id', $id)->first();
        if ($usedInKnowledge) {
            return redirect()->to('/admin/gejala')->with('error', 'Gejala tidak dapat dihapus karena digunakan dalam basis pengetahuan!');
        }
        
        if ($this->gejalaModel->delete($id)) {
            $this->logActivity('Menghapus gejala: ' . $gejala['nama_gejala']);
            return redirect()->to('/admin/gejala')->with('success', 'Gejala berhasil dihapus!');
        } else {
            return redirect()->to('/admin/gejala')->with('error', 'Gagal menghapus gejala!');
        }
    }
    
    // ========== MANAJEMEN PENYAKIT ==========
    public function penyakit()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        $search = $this->request->getGet('search');
        $penyakitModel = new PenyakitModel();
        
        if ($search) {
            $penyakit = $penyakitModel->like('nama_penyakit', $search)
                                    ->orLike('kode_penyakit', $search)
                                    ->orderBy('kode_penyakit', 'ASC')
                                    ->findAll();
            $total = count($penyakit);
        } else {
            $penyakit = $penyakitModel->getAllPenyakit();
            $total = count($penyakit);
        }
        
        $data = [
            'title' => 'Manajemen Penyakit',
            'penyakit' => $penyakit,
            'total' => $total,
            'search' => $search,
            'sidebarActive' => 'penyakit'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/penyakit', $data);
    }
    
    public function tambahPenyakit()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'kode_penyakit' => 'required|is_unique[penyakit.kode_penyakit]',
                'nama_penyakit' => 'required'
            ]);
            
            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
            
            $data = [
                'kode_penyakit' => $this->request->getPost('kode_penyakit'),
                'nama_penyakit' => $this->request->getPost('nama_penyakit'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'solusi' => $this->request->getPost('solusi'),
                'pencegahan' => $this->request->getPost('pencegahan'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Validasi kode penyakit unik
            $existing = $this->penyakitModel->where('kode_penyakit', $data['kode_penyakit'])->first();
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'Kode penyakit sudah digunakan!');
            }
            
            if ($this->penyakitModel->insert($data)) {
                $this->logActivity('Menambah penyakit: ' . $data['nama_penyakit']);
                return redirect()->to('/admin/penyakit')->with('success', 'Penyakit berhasil ditambahkan!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal menambahkan penyakit!');
            }
        }
        
        // Generate kode penyakit otomatis
        $lastPenyakit = $this->penyakitModel->getLastKodePenyakit();
        $nextKode = 'P001';
        if ($lastPenyakit) {
            $lastNumber = intval(substr($lastPenyakit['kode_penyakit'], 1));
            $nextKode = 'P' . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        }
        
        $data = [
            'title' => 'Tambah Penyakit',
            'next_kode' => $nextKode,
            'sidebarActive' => 'penyakit'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/tambah_penyakit', $data);
    }
    
    public function detailPenyakit($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $penyakit = $this->penyakitModel->find($id);
        if (!$penyakit) {
            return redirect()->to('/admin/penyakit')->with('error', 'Penyakit tidak ditemukan!');
        }
        
        $data = [
            'title' => 'Detail Penyakit',
            'penyakit' => $penyakit,
            'sidebarActive' => 'penyakit'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/detail_penyakit', $data);
    }
    
    public function editPenyakit($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $penyakit = $this->penyakitModel->find($id);
        if (!$penyakit) {
            return redirect()->to('/admin/penyakit')->with('error', 'Penyakit tidak ditemukan!');
        }
        
        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'kode_penyakit' => "required|is_unique[penyakit.kode_penyakit,id,{$id}]",
                'nama_penyakit' => 'required'
            ]);
            
            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
            
            $data = [
                'kode_penyakit' => $this->request->getPost('kode_penyakit'),
                'nama_penyakit' => $this->request->getPost('nama_penyakit'),
                'deskripsi' => $this->request->getPost('deskripsi'),
                'solusi' => $this->request->getPost('solusi'),
                'pencegahan' => $this->request->getPost('pencegahan'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Validasi kode penyakit unik (kecuali untuk data yang sama)
            $existing = $this->penyakitModel->where('kode_penyakit', $data['kode_penyakit'])->where('id !=', $id)->first();
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'Kode penyakit sudah digunakan!');
            }
            
            if ($this->penyakitModel->update($id, $data)) {
                $this->logActivity('Mengedit penyakit: ' . $data['nama_penyakit']);
                return redirect()->to('/admin/penyakit')->with('success', 'Penyakit berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate penyakit!');
            }
        }
        
        $data = [
            'title' => 'Edit Penyakit',
            'penyakit' => $penyakit,
            'sidebarActive' => 'penyakit'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/edit_penyakit', $data);
    }
    
    public function hapusPenyakit($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $penyakit = $this->penyakitModel->find($id);
        if (!$penyakit) {
            return redirect()->to('/admin/penyakit')->with('error', 'Penyakit tidak ditemukan!');
        }
        
        // Cek apakah penyakit digunakan di basis pengetahuan
        $usedInKnowledge = $this->basisPengetahuanModel->where('penyakit_id', $id)->first();
        if ($usedInKnowledge) {
            return redirect()->to('/admin/penyakit')->with('error', 'Penyakit tidak dapat dihapus karena digunakan dalam basis pengetahuan!');
        }
        
        if ($this->penyakitModel->delete($id)) {
            $this->logActivity('Menghapus penyakit: ' . $penyakit['nama_penyakit']);
            return redirect()->to('/admin/penyakit')->with('success', 'Penyakit berhasil dihapus!');
        } else {
            return redirect()->to('/admin/penyakit')->with('error', 'Gagal menghapus penyakit!');
        }
    }
    
    // ========== RIWAYAT DIAGNOSIS ==========
    public function riwayat()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        $search = $this->request->getGet('search');
        $diagnosisModel = new DiagnosisModel();
        
        if ($search) {
            $diagnosis = $diagnosisModel->like('nama_pasien', $search)
                                      ->orLike('kode_diagnosis', $search)
                                      ->orderBy('created_at', 'DESC')
                                      ->findAll();
        } else {
            $diagnosis = $diagnosisModel->orderBy('created_at', 'DESC')->findAll();
        }
        
        $data = [
            'title' => 'Riwayat Diagnosis',
            'diagnosis' => $diagnosis,
            'search' => $search,
            'sidebarActive' => 'riwayat'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/riwayat', $data);
    }
    
    public function detailDiagnosis($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $diagnosis = $this->diagnosisModel->find($id);
        
        if (!$diagnosis) {
            return redirect()->to('/admin/riwayat')->with('error', 'Data diagnosis tidak ditemukan!');
        }
        
        // Decode JSON data
        $hasil = json_decode($diagnosis['hasil_diagnosis'], true);
        $gejala_terpilih = json_decode($diagnosis['gejala_terpilih'], true);
        
        // Format probabilities untuk display
        if (isset($hasil['probabilities']) && is_array($hasil['probabilities'])) {
            $formattedProbabilities = [];
            foreach ($hasil['probabilities'] as $penyakitKode => $probability) {
                $penyakit = $this->penyakitModel->getPenyakitByKode($penyakitKode);
                $formattedProbabilities[] = [
                    'penyakit' => $penyakit ? $penyakit['nama_penyakit'] : $penyakitKode,
                    'probability' => $probability,
                    'kode' => $penyakitKode
                ];
            }
            $hasil['formatted_probabilities'] = $formattedProbabilities;
        }
        
        $data = [
            'title' => 'Detail Diagnosis',
            'diagnosis' => $diagnosis,
            'hasil' => $hasil,
            'gejala_terpilih' => $gejala_terpilih,
            'sidebarActive' => 'riwayat'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/detail_diagnosis', $data);
    }
    
    public function hapusDiagnosis($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $diagnosis = $this->diagnosisModel->find($id);
        if (!$diagnosis) {
            return redirect()->to('/admin/riwayat')->with('error', 'Data diagnosis tidak ditemukan!');
        }
        
        if ($this->diagnosisModel->delete($id)) {
            $this->logActivity('Menghapus diagnosis: ' . $diagnosis['kode_diagnosis']);
            return redirect()->to('/admin/riwayat')->with('success', 'Data diagnosis berhasil dihapus!');
        } else {
            return redirect()->to('/admin/riwayat')->with('error', 'Gagal menghapus data diagnosis!');
        }
    }
    
    // ========== PROFILE TIM PENGEMBANG ==========
    public function profile()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        $data = [
            'title' => 'Tim Pengembang - Sistem Pakar Diabetes',
            'sidebarActive' => 'profile'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/profile', $data);
    }
    
    // ========== BACKUP & EXPORT ==========
    public function backup()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $data = [
            'title' => 'Backup & Export Data',
            'sidebarActive' => 'backup'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/backup', $data);
    }

    public function exportData($type = 'json')
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        // Get all data
        $data = [
            'gejala' => $this->gejalaModel->getAllGejala(),
            'penyakit' => $this->penyakitModel->getAllPenyakit(),
            'basis_pengetahuan' => $this->basisPengetahuanModel->getAllWithRelations(),
            'users' => $this->userModel->getAllUsers(),
            'exported_at' => date('Y-m-d H:i:s'),
            'system_version' => '1.0.0'
        ];

        switch ($type) {
            case 'json':
                return $this->response->setJSON($data);
                
            case 'csv':
                // Implement CSV export
                $this->exportCSV($data);
                break;
                
            case 'pdf':
                // Implement PDF export
                $this->exportPDF($data);
                break;
                
            default:
                return $this->response->setJSON($data);
        }
    }

    public function importData()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        if ($this->request->getMethod() === 'post') {
            $file = $this->request->getFile('import_file');
            
            if ($file && $file->isValid()) {
                $extension = $file->getExtension();
                
                if ($extension === 'json') {
                    $json = file_get_contents($file->getTempName());
                    $data = json_decode($json, true);
                    
                    // Validate and import data
                    if ($this->validateImportData($data)) {
                        $this->processImport($data);
                        $this->logActivity('Import data sistem');
                        return redirect()->to('/admin/backup')->with('success', 'Data berhasil diimport!');
                    } else {
                        return redirect()->to('/admin/backup')->with('error', 'Format data tidak valid!');
                    }
                } else {
                    return redirect()->to('/admin/backup')->with('error', 'Hanya file JSON yang didukung!');
                }
            }
            
            return redirect()->to('/admin/backup')->with('error', 'File tidak valid!');
        }
    }

    // ========== SYSTEM UTILITIES ==========
    public function systemInfo()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $data = [
            'title' => 'Informasi Sistem',
            'sidebarActive' => 'system'
        ];
        
        // System information
        $data['system_info'] = [
            'php_version' => phpversion(),
            'codeigniter_version' => \CodeIgniter\CodeIgniter::CI_VERSION,
            'database_driver' => env('database.default.DSN'),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'memory_usage' => round(memory_get_usage(true) / 1024 / 1024, 2) . ' MB',
            'max_memory' => ini_get('memory_limit'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size')
        ];

        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/system_info', $data);
    }

    public function clearCache()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $cache = \Config\Services::cache();
        $cache->clean();
        
        $this->logActivity('Membersihkan cache sistem');
        return redirect()->to('/admin/system-info')->with('success', 'Cache berhasil dibersihkan!');
    }

    // ========== PROTECTED METHODS ==========
    
    /**
     * Get sidebar data for all admin pages
     */
    protected function getSidebarData()
    {
        try {
            return [
                'total_gejala' => (int) $this->gejalaModel->countAll(),
                'total_penyakit' => (int) $this->penyakitModel->countAll(),
                'total_diagnosis' => (int) $this->diagnosisModel->countAll(),
                'total_users' => (int) $this->userModel->countAll()
            ];
        } catch (\Exception $e) {
            // Return default values if there's an error
            return [
                'total_gejala' => 0,
                'total_penyakit' => 0,
                'total_diagnosis' => 0,
                'total_users' => 0
            ];
        }
    }

    /**
     * Render view with admin layout
     */
    protected function renderView($view, $data = [])
    {
        $data['session'] = session();
        
        // Add flashdata to view data
        $data['success'] = session()->getFlashdata('success');
        $data['error'] = session()->getFlashdata('error');
        $data['warning'] = session()->getFlashdata('warning');
        $data['info'] = session()->getFlashdata('info');
        
        return view($view, $data);
    }

    /**
     * Check if user is logged in
     */
    protected function isLoggedIn()
    {
        return session()->get('logged_in') === true;
    }

    /**
     * Log activity to file and database
     */
    private function logActivity($activity)
    {
        $logData = [
            'user_id' => session()->get('user_id'),
            'username' => session()->get('username'),
            'activity' => $activity,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Simpan ke database
        if (class_exists('App\Models\LogModel')) {
            $this->logModel->logActivity(
                $logData['user_id'],
                $logData['username'],
                $logData['activity'],
                $logData['ip_address'],
                $logData['user_agent']
            );
        }
        
        // Simpan ke file log
        $this->saveToLogFile($logData);
    }
    
    private function saveToLogFile($logData)
    {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] " .
                     "USER: " . $logData['username'] . " (" . $logData['user_id'] . ") | " .
                     "ACTIVITY: " . $logData['activity'] . " | " .
                     "IP: " . $logData['ip_address'] . " | " .
                     "UA: " . $logData['user_agent'] . PHP_EOL;
        
        $logFile = WRITEPATH . 'logs/admin_activity.log';
        file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    }
    
    // ========== NOTIFICATION METHODS ==========
    public function getNotifications()
    {
        if (!$this->isLoggedIn()) {
            return [];
        }
        
        $notifications = [];
        
        // Cek diagnosis hari ini
        $diagnosisHariIni = $this->diagnosisModel
            ->where('DATE(created_at)', date('Y-m-d'))
            ->countAllResults();
        
        if ($diagnosisHariIni > 0) {
            $notifications[] = [
                'type' => 'info',
                'message' => "Ada $diagnosisHariIni diagnosis hari ini",
                'icon' => 'fa-stethoscope',
                'time' => 'Hari ini'
            ];
        }
        
        // Cek jika ada data yang perlu perhatian
        $totalGejala = $this->gejalaModel->countAll();
        if ($totalGejala < 5) {
            $notifications[] = [
                'type' => 'warning',
                'message' => 'Data gejala kurang dari 5, tambahkan lebih banyak gejala',
                'icon' => 'fa-exclamation-triangle',
                'time' => 'Perhatian'
            ];
        }
        
        return $notifications;
    }

    // ========== PRIVATE HELPER METHODS ==========
    
    private function validateImportData($data)
    {
        return isset($data['gejala']) && isset($data['penyakit']) && isset($data['basis_pengetahuan']);
    }

    private function processImport($data)
    {
        // Clear existing data (with caution)
        $this->basisPengetahuanModel->truncate();
        
        // Import new data
        if (!empty($data['gejala'])) {
            // Only insert if table is empty to avoid conflicts
            if ($this->gejalaModel->countAll() == 0) {
                $this->gejalaModel->insertBatch($data['gejala']);
            }
        }
        
        if (!empty($data['penyakit'])) {
            if ($this->penyakitModel->countAll() == 0) {
                $this->penyakitModel->insertBatch($data['penyakit']);
            }
        }
        
        if (!empty($data['basis_pengetahuan'])) {
            $this->basisPengetahuanModel->insertBatch($data['basis_pengetahuan']);
        }
    }

    private function exportCSV($data)
    {
        // Simple CSV export implementation
        $filename = 'sistem_pakar_diabetes_export_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Export gejala
        fputcsv($output, ['=== DATA GEJALA ===']);
        fputcsv($output, ['Kode', 'Nama Gejala', 'Deskripsi']);
        foreach ($data['gejala'] as $gejala) {
            fputcsv($output, [
                $gejala['kode_gejala'],
                $gejala['nama_gejala'],
                $gejala['deskripsi'] ?? ''
            ]);
        }
        
        fputcsv($output, []); // Empty line
        
        // Export penyakit
        fputcsv($output, ['=== DATA PENYAKIT ===']);
        fputcsv($output, ['Kode', 'Nama Penyakit', 'Deskripsi']);
        foreach ($data['penyakit'] as $penyakit) {
            fputcsv($output, [
                $penyakit['kode_penyakit'],
                $penyakit['nama_penyakit'],
                $penyakit['deskripsi'] ?? ''
            ]);
        }
        
        fclose($output);
        exit;
    }

    private function exportPDF($data)
    {
        // Simple PDF export - in real implementation, use DomPDF or similar
        $filename = 'sistem_pakar_diabetes_export_' . date('Y-m-d') . '.pdf';
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        // Simple PDF content - in real app, use proper PDF library
        echo "SISTEM PAKAR DIABETES - DATA EXPORT\n";
        echo "Tanggal: " . date('Y-m-d H:i:s') . "\n\n";
        
        echo "DATA GEJALA:\n";
        foreach ($data['gejala'] as $gejala) {
            echo "{$gejala['kode_gejala']} - {$gejala['nama_gejala']}\n";
        }
        
        echo "\nDATA PENYAKIT:\n";
        foreach ($data['penyakit'] as $penyakit) {
            echo "{$penyakit['kode_penyakit']} - {$penyakit['nama_penyakit']}\n";
        }
        
        exit;
    }
}