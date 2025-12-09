<?php
namespace App\Controllers;

use App\Models\GejalaModel;

class Gejala extends BaseController
{
    protected $gejalaModel;
    
    public function __construct()
    {
        $this->gejalaModel = new GejalaModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Semua Gejala Diabetes',
            'gejala' => $this->gejalaModel->getAllGejala(),
            'total_gejala' => $this->gejalaModel->countAll()
        ];
        
        return view('all_gejala', $data);
    }

    /**
     * API endpoint for gejala data
     */
    public function apiGejala()
    {
        if (!$this->request->is('ajax')) {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $gejala = $this->gejalaModel->getAllGejala();
        
        return $this->jsonResponse([
            'success' => true,
            'data' => $gejala,
            'total' => count($gejala)
        ]);
    }

    /**
     * Search gejala API
     */
    public function apiSearch()
    {
        if (!$this->request->is('ajax')) {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $keyword = $this->request->getGet('q');
        
        if (empty($keyword)) {
            $gejala = $this->gejalaModel->getAllGejala();
        } else {
            $gejala = $this->gejalaModel->searchGejala($keyword);
        }

        return $this->jsonResponse([
            'success' => true,
            'data' => $gejala,
            'keyword' => $keyword
        ]);
    }
}