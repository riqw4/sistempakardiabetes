<?php
namespace App\Models;

use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table = 'logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'username', 'activity', 'ip_address', 'user_agent', 'created_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    
    public function getLogs($limit = 50)
    {
        return $this->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
    
    public function getUserLogs($userId, $limit = 20)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
    
    public function logActivity($userId, $username, $activity, $ipAddress, $userAgent)
    {
        $data = [
            'user_id' => $userId,
            'username' => $username,
            'activity' => $activity,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->insert($data);
    }
    
    public function getActivityStats($days = 7)
    {
        return $this->select("DATE(created_at) as date, COUNT(*) as count")
                    ->where("created_at >= DATE_SUB(NOW(), INTERVAL $days DAY)")
                    ->groupBy('DATE(created_at)')
                    ->orderBy('date', 'ASC')
                    ->findAll();
    }
}