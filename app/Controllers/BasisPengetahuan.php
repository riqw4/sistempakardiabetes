<?php

namespace App\Controllers;

use App\Models\BasisPengetahuanModel;
use App\Models\GejalaModel;
use App\Models\PenyakitModel;

class BasisPengetahuan extends BaseController
{
    protected $basisPengetahuanModel;
    protected $gejalaModel;
    protected $penyakitModel;
    
    public function __construct()
    {
        $this->basisPengetahuanModel = new BasisPengetahuanModel();
        $this->gejalaModel = new GejalaModel();
        $this->penyakitModel = new PenyakitModel();
    }
    
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        $search = $this->request->getGet('search');
        
        // Get all pengetahuan dengan join
        if ($search) {
            $pengetahuan = $this->basisPengetahuanModel
                ->select('basis_pengetahuan.*, penyakit.nama_penyakit, penyakit.kode_penyakit, gejala.nama_gejala, gejala.kode_gejala')
                ->join('penyakit', 'penyakit.id = basis_pengetahuan.penyakit_id')
                ->join('gejala', 'gejala.id = basis_pengetahuan.gejala_id')
                ->groupStart()
                    ->like('penyakit.nama_penyakit', $search)
                    ->orLike('penyakit.kode_penyakit', $search)
                    ->orLike('gejala.nama_gejala', $search)
                    ->orLike('gejala.kode_gejala', $search)
                ->groupEnd()
                ->orderBy('penyakit.kode_penyakit', 'ASC')
                ->orderBy('gejala.kode_gejala', 'ASC')
                ->findAll();
        } else {
            $pengetahuan = $this->basisPengetahuanModel
                ->select('basis_pengetahuan.*, penyakit.nama_penyakit, penyakit.kode_penyakit, gejala.nama_gejala, gejala.kode_gejala')
                ->join('penyakit', 'penyakit.id = basis_pengetahuan.penyakit_id')
                ->join('gejala', 'gejala.id = basis_pengetahuan.gejala_id')
                ->orderBy('penyakit.kode_penyakit', 'ASC')
                ->orderBy('gejala.kode_gejala', 'ASC')
                ->findAll();
        }
        
        $data = [
            'title' => 'Basis Pengetahuan',
            'pengetahuan' => $pengetahuan,
            'gejala' => $this->gejalaModel->findAll(),
            'penyakit' => $this->penyakitModel->findAll(),
            'search' => $search,
            'sidebarActive' => 'basis_pengetahuan'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/basis_pengetahuan', $data);
    }
    
    public function tambah()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'penyakit_id' => 'required',
                'gejala_id' => 'required',
                'probabilitas' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[1]'
            ]);
            
            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
            
            $data = [
                'penyakit_id' => $this->request->getPost('penyakit_id'),
                'gejala_id' => $this->request->getPost('gejala_id'),
                'probabilitas' => $this->request->getPost('probabilitas')
            ];
            
            // Validasi duplikat
            $existing = $this->basisPengetahuanModel
                ->where('penyakit_id', $data['penyakit_id'])
                ->where('gejala_id', $data['gejala_id'])
                ->first();
                
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'Kombinasi penyakit dan gejala sudah ada!');
            }
            
            if ($this->basisPengetahuanModel->insert($data)) {
                $this->logActivity('Menambah basis pengetahuan');
                return redirect()->to('/admin/basis-pengetahuan')->with('success', 'Basis pengetahuan berhasil ditambahkan!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal menambahkan basis pengetahuan!');
            }
        }
        
        $data = [
            'title' => 'Tambah Basis Pengetahuan',
            'gejala' => $this->gejalaModel->findAll(),
            'penyakit' => $this->penyakitModel->findAll(),
            'sidebarActive' => 'basis_pengetahuan'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/tambah_basis_pengetahuan', $data);
    }
    
    public function edit($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $pengetahuan = $this->basisPengetahuanModel->find($id);
        if (!$pengetahuan) {
            return redirect()->to('/admin/basis-pengetahuan')->with('error', 'Data tidak ditemukan!');
        }
        
        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'probabilitas' => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[1]'
            ]);
            
            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
            
            $data = [
                'probabilitas' => $this->request->getPost('probabilitas'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            if ($this->basisPengetahuanModel->update($id, $data)) {
                $this->logActivity('Mengedit basis pengetahuan ID: ' . $id);
                return redirect()->to('/admin/basis-pengetahuan')->with('success', 'Basis pengetahuan berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate basis pengetahuan!');
            }
        }
        
        // Get relation data for display
        $pengetahuanWithRelation = $this->basisPengetahuanModel
            ->select('basis_pengetahuan.*, penyakit.nama_penyakit, penyakit.kode_penyakit, gejala.nama_gejala, gejala.kode_gejala')
            ->join('penyakit', 'penyakit.id = basis_pengetahuan.penyakit_id')
            ->join('gejala', 'gejala.id = basis_pengetahuan.gejala_id')
            ->where('basis_pengetahuan.id', $id)
            ->first();
        
        $data = [
            'title' => 'Edit Basis Pengetahuan',
            'pengetahuan' => $pengetahuanWithRelation,
            'gejala' => $this->gejalaModel->findAll(),
            'penyakit' => $this->penyakitModel->findAll(),
            'sidebarActive' => 'basis_pengetahuan'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/edit_basis_pengetahuan', $data);
    }
    
    public function hapus($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $pengetahuan = $this->basisPengetahuanModel->find($id);
        if (!$pengetahuan) {
            return redirect()->to('/admin/basis-pengetahuan')->with('error', 'Data tidak ditemukan!');
        }
        
        if ($this->basisPengetahuanModel->delete($id)) {
            $this->logActivity('Menghapus basis pengetahuan ID: ' . $id);
            return redirect()->to('/admin/basis-pengetahuan')->with('success', 'Basis pengetahuan berhasil dihapus!');
        } else {
            return redirect()->to('/admin/basis-pengetahuan')->with('error', 'Gagal menghapus basis pengetahuan!');
        }
    }

    /**
     * API untuk mendapatkan basis pengetahuan
     */
    public function apiBasisPengetahuan()
    {
        if (!$this->request->is('ajax')) {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $pengetahuan = $this->basisPengetahuanModel->getAllWithRelations();
        
        return $this->jsonResponse([
            'success' => true,
            'data' => $pengetahuan,
            'total' => count($pengetahuan)
        ]);
    }

    /**
     * Log activity method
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
        
        // Simpan ke file log
        $logMessage = "[" . date('Y-m-d H:i:s') . "] " .
                     "USER: " . $logData['username'] . " (" . $logData['user_id'] . ") | " .
                     "ACTIVITY: " . $logData['activity'] . " | " .
                     "IP: " . $logData['ip_address'] . " | " .
                     "UA: " . $logData['user_agent'] . PHP_EOL;
        
        $logFile = WRITEPATH . 'logs/admin_activity.log';
        file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    }
}