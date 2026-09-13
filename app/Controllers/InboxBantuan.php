<?php

namespace App\Controllers;

use App\Models\InboxBantuanModel;

class InboxBantuan extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new InboxBantuanModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Inbox Bantuan',
            'messages' => $this->model->orderBy('created_at', 'DESC')->findAll()
        ];
        return view('inbox/index', $data);
    }

    /**
     * Mark a message as read via AJAX or direct call
     */
    public function markRead($id)
    {
        $this->model->update($id, ['status' => 'read']);
        return $this->response->setJSON(['success' => true]);
    }
}
