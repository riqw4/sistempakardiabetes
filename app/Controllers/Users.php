<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    
    public function index()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        $search = $this->request->getGet('search');
        
        if ($search) {
            $users = $this->userModel->like('username', $search)
                                   ->orLike('nama', $search)
                                   ->orderBy('created_at', 'DESC')
                                   ->findAll();
        } else {
            $users = $this->userModel->findAll();
        }
        
        $data = [
            'title' => 'Manajemen Pengguna',
            'users' => $users,
            'search' => $search,
            'sidebarActive' => 'users'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/users', $data);
    }
    
    public function tambah()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'username' => 'required|is_unique[users.username]',
                'password' => 'required|min_length[6]',
                'nama' => 'required',
                'level' => 'required|in_list[admin,user]'
            ]);
            
            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
            
            $data = [
                'username' => $this->request->getPost('username'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'nama' => $this->request->getPost('nama'),
                'level' => $this->request->getPost('level'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Validasi username unik
            $existing = $this->userModel->where('username', $data['username'])->first();
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'Username sudah digunakan!');
            }
            
            if ($this->userModel->insert($data)) {
                $this->logActivity('Menambah user: ' . $data['nama']);
                return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal menambahkan user!');
            }
        }
        
        $data = [
            'title' => 'Tambah User',
            'sidebarActive' => 'users'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/tambah_user', $data);
    }
    
    public function edit($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan!');
        }
        
        if ($this->request->getMethod() === 'post') {
            $validationRules = [
                'nama' => 'required',
                'level' => 'required|in_list[admin,user]'
            ];
            
            $password = $this->request->getPost('password');
            if (!empty($password)) {
                $validationRules['password'] = 'min_length[6]';
            }
            
            $validation = \Config\Services::validation();
            $validation->setRules($validationRules);
            
            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }
            
            $data = [
                'nama' => $this->request->getPost('nama'),
                'level' => $this->request->getPost('level'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Jika password diisi, update password
            if (!empty($password)) {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
            
            if ($this->userModel->update($id, $data)) {
                $this->logActivity('Mengedit user: ' . $data['nama']);
                return redirect()->to('/admin/users')->with('success', 'User berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate user!');
            }
        }
        
        $data = [
            'title' => 'Edit User',
            'user' => $user,
            'sidebarActive' => 'users'
        ];
        
        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());
        
        return $this->renderView('admin/edit_user', $data);
    }
    
    public function hapus($id)
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }
        
        // Cegah menghapus diri sendiri
        if ($id == session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Tidak dapat menghapus akun sendiri!');
        }
        
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan!');
        }
        
        if ($this->userModel->delete($id)) {
            $this->logActivity('Menghapus user: ' . $user['nama']);
            return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus!');
        } else {
            return redirect()->to('/admin/users')->with('error', 'Gagal menghapus user!');
        }
    }

    /**
     * User profile
     */
    public function profile()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/admin/login');
        }

        $user_id = session()->get('user_id');
        $user = $this->userModel->find($user_id);

        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'nama' => 'required',
                'current_password' => 'required'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }

            // Verify current password
            if (!password_verify($this->request->getPost('current_password'), $user['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password saat ini salah!');
            }

            $data = [
                'nama' => $this->request->getPost('nama'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $new_password = $this->request->getPost('new_password');
            if (!empty($new_password)) {
                $data['password'] = password_hash($new_password, PASSWORD_DEFAULT);
            }

            if ($this->userModel->update($user_id, $data)) {
                // Update session nama
                session()->set('nama', $data['nama']);
                $this->logActivity('Update profile user');
                return redirect()->to('/admin/users/profile')->with('success', 'Profile berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mengupdate profile!');
            }
        }

        $data = [
            'title' => 'Profile User',
            'user' => $user,
            'sidebarActive' => 'profile'
        ];

        // Merge dengan sidebar data
        $data = array_merge($data, $this->getSidebarData());

        return $this->renderView('admin/user_profile', $data);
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