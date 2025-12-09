<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Kontak - Sistem Pakar Diabetes'
        ];
        
        return view('contact', $data);
    }

    public function send()
    {
        // Handle contact form submission
        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'name' => 'required',
                'email' => 'required|valid_email',
                'message' => 'required|min_length[10]'
            ]);

            if ($validation->withRequest($this->request)->run()) {
                // Process the contact form (send email, save to database, etc.)
                session()->setFlashdata('success', 'Pesan Anda telah berhasil dikirim!');
                return redirect()->to('/contact');
            } else {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
        }
        
        return redirect()->to('/contact');
    }
}