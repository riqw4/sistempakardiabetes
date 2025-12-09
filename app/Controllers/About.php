<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Tentang Sistem - Sistem Pakar Diabetes'
        ];
        
        return view('about', $data);
    }
}