<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table            = 'activity_log';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'aktivitas', 'tanggal'
    ];

    public function getLogsWithUser()
    {
        $builder = $this->db->table($this->table);
        $builder->select('activity_log.*, users.username');
        $builder->join('users', 'users.id = activity_log.user_id', 'left');
        $builder->orderBy('activity_log.tanggal', 'DESC');
        return $builder->get()->getResult();
    }
}
