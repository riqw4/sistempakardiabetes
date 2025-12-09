<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'nama', 'level', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
    
    public function getAllUsers()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }
    
    public function countAll()
    {
        return $this->countAllResults();
    }

    // Method untuk create user dengan password hashing
    public function createUser($data)
    {
        // Hash password jika ada
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->insert($data);
    }

    // Method untuk update user dengan password hashing
    public function updateUser($id, $data)
    {
        // Hash password jika diupdate
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            // Hapus password dari data jika tidak diupdate
            unset($data['password']);
        }
        
        return $this->update($id, $data);
    }

    // Method untuk membuat user admin default
    public function createDefaultAdmin()
    {
        // Cek apakah sudah ada admin
        $adminExists = $this->where('username', 'admin')->first();
        
        if (!$adminExists) {
            $data = [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'nama' => 'Administrator',
                'level' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            return $this->insert($data);
        }
        
        return false;
    }
}