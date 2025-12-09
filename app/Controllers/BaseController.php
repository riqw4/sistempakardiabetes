<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class BaseController extends Controller
{
    protected $helpers = ['form', 'url', 'session', 'text', 'security', 'gejala'];
    
    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        // Load helper gejala jika diperlukan
        helper(['form', 'url', 'session', 'text', 'security', 'gejala']);
    }
    
    protected function isLoggedIn()
    {
        return session()->get('logged_in') === true;
    }
    
    protected function checkAdminAccess()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        if (session()->get('level') !== 'admin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak!');
        }
        
        return true;
    }
    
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
    
    protected function getSidebarData()
    {
        $gejalaModel = new \App\Models\GejalaModel();
        $penyakitModel = new \App\Models\PenyakitModel();
        $diagnosisModel = new \App\Models\DiagnosisModel();
        $userModel = new \App\Models\UserModel();
        
        try {
            return [
                'total_gejala' => (int) $gejalaModel->countAll(),
                'total_penyakit' => (int) $penyakitModel->countAll(),
                'total_diagnosis' => (int) $diagnosisModel->countAll(),
                'total_users' => (int) $userModel->countAll()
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

    // ... method lainnya tetap sama


    /**
     * Format JSON response
     */
    protected function jsonResponse($data, $status = 200)
    {
        return $this->response->setStatusCode($status)->setJSON($data);
    }

    /**
     * Validate required fields
     */
    protected function validateRequired($data, $requiredFields)
    {
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }
        return true;
    }

    /**
     * Sanitize input data
     */
    protected function sanitizeData($data)
    {
        $sanitized = [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $sanitized[$key] = htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
            } else {
                $sanitized[$key] = $value;
            }
        }
        return $sanitized;
    }

    /**
     * Debug method untuk development
     */
    protected function debug($data, $die = false)
    {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        
        if ($die) {
            die();
        }
    }
}