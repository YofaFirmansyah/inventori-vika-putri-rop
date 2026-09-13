<?php

namespace App\Models;

use CodeIgniter\Model;

class InboxBantuanModel extends Model
{
    protected $table            = 'inbox_bantuan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama', 'email_whatsapp', 'pesan', 'status'
    ];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
}
